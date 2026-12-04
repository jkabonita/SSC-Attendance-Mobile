import React, { useMemo, useState } from "react";
import { Text, View } from "react-native";
import { router } from "expo-router";
import {
  Button,
  Feedback,
  Field,
  Loading,
  OfficerDetails,
  Screen,
  ui,
  type Officer,
} from "../../components/AttendanceUI";
import { useApiResource } from "../../hooks/useApiResource";

interface Dashboard {
  officer_count: number;
  present_today: number;
  absent_today: number;
  late_today: number;
  excused_today: number;
  date: string;
  officers: Officer[];
}
export default function DashboardScreen() {
  const { data, error, loading, refreshing, refresh } =
    useApiResource<Dashboard>("/api/dashboard");
  const [search, setSearch] = useState("");
  const officers = useMemo(() => {
    const term = search.trim().toLocaleLowerCase();
    return (data?.officers || []).filter((officer) =>
      [officer.name, officer.position, officer.program_year_section].some(
        (value) => value?.toLocaleLowerCase().includes(term),
      ),
    );
  }, [data, search]);
  return (
    <Screen
      title="Attendance overview"
      subtitle={
        data?.date ? "Event date · " + data.date : "Daily officer attendance"
      }
    >
      <Feedback error={error} />
      {loading ? <Loading /> : null}
      <View style={ui.row}>
        {[
          ["Officers", data?.officer_count],
          ["Present", data?.present_today],
          ["Absent", data?.absent_today],
          ["Late", data?.late_today],
          ["Excused", data?.excused_today],
        ].map(([label, count]) => (
          <View
            style={[ui.card, { flexGrow: 1, minWidth: 110 }]}
            key={String(label)}
          >
            <Text style={ui.subtitle}>{label}</Text>
            <Text style={[ui.title, { color: "#2563eb" }]}>{count ?? 0}</Text>
          </View>
        ))}
      </View>
      <View style={ui.row}>
        <Button
          title="Record attendance"
          onPress={() => router.push("/(tabs)/record-attendance")}
        />
        <Button
          title="Manage officers"
          secondary
          onPress={() => router.push("/(tabs)/officers")}
        />
        <Button
          title={refreshing ? "Refreshing…" : "Refresh"}
          secondary
          disabled={refreshing}
          onPress={() => void refresh()}
        />
      </View>
      <Field
        label="Search officers"
        value={search}
        onChangeText={setSearch}
        placeholder="Name, position, or program"
      />
      {officers.slice(0, 10).map((officer) => (
        <View key={officer.id} style={ui.card}>
          <OfficerDetails officer={officer} />
        </View>
      ))}
      {!loading && officers.length === 0 ? (
        <Text style={ui.subtitle}>No officers match your search.</Text>
      ) : null}
      {officers.length > 10 ? (
        <Text style={ui.subtitle}>
          Showing the first 10 matches. Open Manage officers to view the full
          roster.
        </Text>
      ) : null}
    </Screen>
  );
}
