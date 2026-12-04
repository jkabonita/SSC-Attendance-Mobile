<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class ApiWorkflowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = true;
    private string $token;
    private int $officer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockCache();
        $this->db->table('users')->insert([
            'name' => 'Test Operator', 'email' => 'operator@example.test',
            'password' => password_hash('Synthetic-Test-Password!', PASSWORD_DEFAULT),
            'position' => 'Administrator', 'role' => 'admin',
        ]);
        $userId = (int) $this->db->insertID();
        $this->db->table('officers')->insert([
            'name' => 'Alex Sample', 'position' => 'Secretary', 'program_year_section' => 'BSIT 3-A',
        ]);
        $this->officer = (int) $this->db->insertID();
        $issued = service('apiAuth')->issue($userId, false);
        $this->token = $issued['token'];
    }

    private function api(string $method, string $url, ?array $data = null, ?string $token = null)
    {
        $headers = ['Accept' => 'application/json'];
        if ($token !== '') $headers['Authorization'] = 'Bearer ' . ($token ?? $this->token);
        $this->withHeaders($headers)->withBodyFormat('json');
        return $this->call($method, $url, $data);
    }

    public function testLoginIssuesHashedTokenAndLogoutRevokesIt(): void
    {
        $result = $this->api('post', 'api/login', [
            'email' => 'operator@example.test', 'password' => 'Synthetic-Test-Password!', 'remember' => true,
        ], '');
        $result->assertStatus(200);
        $session = json_decode($result->getJSON(), true);
        $this->assertSame(64, strlen($session['token']));
        $this->assertArrayNotHasKey('password', $session['user']);
        $stored = $this->db->table('api_tokens')->where('token_hash', hash('sha256', $session['token']))->get()->getRowArray();
        $this->assertNotNull($stored);
        $this->assertNotSame($stored['token_hash'], $session['token']);
        $this->api('get', 'api/me', null, $session['token'])->assertStatus(200);
        $this->api('post', 'api/logout', [], $session['token'])->assertStatus(200);
        $this->api('get', 'api/me', null, $session['token'])->assertStatus(401);
    }

    public function testInvalidCredentialsAndMalformedLogin(): void
    {
        $this->api('post', 'api/login', ['email' => 'operator@example.test', 'password' => 'wrong'], '')->assertStatus(401);
        $this->api('post', 'api/login', ['email' => ['invalid'], 'password' => 'wrong'], '')->assertStatus(400);
    }

    public function testAllDataAndMutationRoutesRequireBearerAuthentication(): void
    {
        foreach ([
            ['get', 'api/dashboard'], ['get', 'api/me'], ['get', 'api/officers'],
            ['get', 'api/attendance/view'], ['post', 'api/attendance/record'],
            ['post', 'api/attendance/clear'], ['post', 'api/officers'],
            ['put', 'api/officers/1'], ['delete', 'api/officers/1'],
            ['post', 'api/settings/system-name'], ['post', 'api/upload'],
        ] as [$method, $url]) {
            $this->api($method, $url, [], '')->assertStatus(401);
        }
        $this->api('get', 'api/dashboard', null, str_repeat('a', 64))->assertStatus(401);
    }

    public function testExpiredTokensAreRejected(): void
    {
        $this->db->table('api_tokens')->where('token_hash', hash('sha256', $this->token))
            ->update(['expires_at' => '2000-01-01 00:00:00']);
        $this->api('get', 'api/me')->assertStatus(401);
    }

    public function testAttendanceUpdatesTodayAndPreservesHistory(): void
    {
        $this->db->table('attendance')->insert([
            'officer_id' => $this->officer, 'status' => 'Absent', 'event_name' => 'Yesterday',
            'recorded_on' => '2020-01-01', 'created_at' => '2020-01-01 09:00:00',
        ]);
        $this->api('post', 'api/attendance/record', ['officer_id' => $this->officer, 'status' => 'Present'])->assertStatus(200);
        $this->api('post', 'api/attendance/record', ['officer_id' => $this->officer, 'status' => 'Late'])->assertStatus(200);
        $this->assertSame(2, $this->db->table('attendance')->countAllResults());
        $this->assertSame('Absent', $this->db->table('attendance')->where('recorded_on', '2020-01-01')->get()->getRowArray()['status']);
        $dashboard = json_decode($this->api('get', 'api/dashboard')->getJSON(), true);
        $this->assertSame(1, $dashboard['late_today']);
        $this->assertSame(0, $dashboard['absent_today']);
        $this->api('post', 'api/attendance/clear', ['officer_ids' => [$this->officer]])->assertStatus(200);
        $this->assertSame(1, $this->db->table('attendance')->countAllResults());
        $history = json_decode($this->api('get', 'api/attendance/view?date=2020-01-01')->getJSON(), true);
        $this->assertSame('Absent', $history['officers'][0]['status']);
    }

    public function testUndatedLegacyAttendanceRemainsUntouched(): void
    {
        $this->db->table('attendance')->insert([
            'officer_id' => $this->officer, 'status' => 'Absent', 'event_name' => 'Legacy import',
        ]);
        $this->api('post', 'api/attendance/record', ['officer_id' => $this->officer, 'status' => 'Present'])->assertStatus(200);
        $this->api('post', 'api/attendance/clear', ['officer_ids' => [$this->officer]])->assertStatus(200);
        $legacy = $this->db->table('attendance')->get()->getRowArray();
        $this->assertSame('Legacy import', $legacy['event_name']);
        $this->assertNull($legacy['recorded_on']);
        $this->assertSame('Absent', $legacy['status']);
    }

    public function testCorsPreflightAllowsTheConfiguredWebOrigin(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:8081',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'authorization,content-type',
        ])->options('api/attendance/record');
        $response->assertStatus(204);
        $response->assertHeader('Access-Control-Allow-Origin', 'http://localhost:8081');
    }

    public function testInvalidAttendanceDoesNotWrite(): void
    {
        foreach ([['officer_id' => $this->officer, 'status' => 'Unknown'],
                  ['officer_id' => 999999, 'status' => 'Present'],
                  ['officer_id' => [$this->officer], 'status' => 'Present']] as $payload) {
            $this->api('post', 'api/attendance/record', $payload)->assertStatus(400);
        }
        $this->api('post', 'api/attendance/clear', ['officer_ids' => [[1]]])->assertStatus(400);
        $this->api('get', 'api/attendance/view?date=2026-02-30')->assertStatus(400);
        $this->assertSame(0, $this->db->table('attendance')->countAllResults());
    }

    public function testOfficerValidationCrudAndCascade(): void
    {
        $this->api('post', 'api/officers', ['name' => 'A'])->assertStatus(400);
        $response = $this->api('post', 'api/officers', [
            'name' => 'Jamie Example', 'position' => 'Treasurer', 'program_year_section' => 'BSIT 3-A',
            'birthdate' => '', 'email' => 'jamie@example.test',
        ]);
        $response->assertStatus(201);
        $officer = json_decode($response->getJSON(), true)['officer'];
        $id = (int) $officer['id'];
        $this->assertNull($officer['birthdate']);
        $this->api('put', 'api/officers/' . $id, ['name' => 'Jamie Updated'])->assertStatus(200);
        $updated = json_decode($this->api('get', 'api/officers/' . $id)->getJSON(), true);
        $this->assertSame('Jamie Updated', $updated['officer']['name']);
        $this->api('post', 'api/attendance/record', ['officer_id' => $id, 'status' => 'Excused'])->assertStatus(200);
        $this->api('delete', 'api/officers/' . $id)->assertStatus(200);
        $this->api('get', 'api/officers/' . $id)->assertStatus(404);
        $this->assertSame(0, $this->db->table('attendance')->where('officer_id', $id)->countAllResults());
    }

    public function testPublicSettingsExposeNoRosterAndSettingsValidate(): void
    {
        $public = $this->api('get', 'api/settings', null, '');
        $public->assertStatus(200);
        $this->assertArrayNotHasKey('officers', json_decode($public->getJSON(), true));
        $this->api('post', 'api/settings/system-name', ['system_name' => ['bad']])->assertStatus(400);
        $this->api('post', 'api/settings/system-name', ['system_name' => 'Demo SSC'])->assertStatus(200);
        $this->api('get', 'api/settings', null, '')->assertJSONFragment(['system_name' => 'Demo SSC']);
    }

    public function testLegacyGetDeletionIsUnavailable(): void
    {
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('officer/delete/1');
    }

    public function testWebRoutesRequireAuthenticationAndCsrf(): void
    {
        $this->get('dashboard')->assertRedirect();
        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
        $this->post('login', ['email' => 'operator@example.test', 'password' => 'Synthetic-Test-Password!']);

    }
}
