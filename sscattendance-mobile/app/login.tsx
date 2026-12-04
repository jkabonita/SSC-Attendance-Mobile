import React, { useState } from "react";
import { Switch, Text, View } from "react-native";
import { useAuth } from "../context/AuthContext";
import {
  Button,
  Feedback,
  Field,
  Screen,
  ui,
} from "../components/AttendanceUI";

export default function LoginScreen() {
  const { signIn } = useAuth();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [remember, setRemember] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  async function submit() {
    if (busy) return;
    if (!email.trim() || !password) {
      setError("Enter your email and password.");
      return;
    }
    setBusy(true);
    setError("");
    try {
      await signIn(email, password, remember);
    } catch (error) {
      setError(error instanceof Error ? error.message : "Unable to sign in.");
    } finally {
      setBusy(false);
    }
  }
  return (
    <Screen
      title="Welcome back."
      subtitle="Sign in to manage officer attendance."
    >
      <View
        style={[ui.card, { maxWidth: 460, width: "100%", alignSelf: "center" }]}
      >
        <Field
          label="Email"
          placeholder="you@example.com"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          textContentType="username"
        />
        <Field
          label="Password"
          value={password}
          onChangeText={setPassword}
          secureTextEntry
          autoComplete="current-password"
          textContentType="password"
          onSubmitEditing={() => void submit()}
        />
        <View style={[ui.row, { justifyContent: "space-between" }]}>
          <Text style={ui.subtitle}>Remember me on this device</Text>
          <Switch
            accessibilityLabel="Remember me"
            value={remember}
            onValueChange={setRemember}
          />
        </View>
        <Feedback error={error} />
        <Button
          title={busy ? "Signing in…" : "Sign in"}
          disabled={busy}
          onPress={() => void submit()}
        />
      </View>
    </Screen>
  );
}
