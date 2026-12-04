import React, { useState } from "react";
import { Text, View } from "react-native";
import { useAuth } from "../../context/AuthContext";
import { Button, Feedback, Screen, ui } from "../../components/AttendanceUI";

export default function ProfileScreen() {
  const { user, signOut } = useAuth();
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  async function logout() {
    setBusy(true);
    try {
      await signOut();
    } catch {
      setError(
        "Signed out locally. The server could not be reached to revoke the session.",
      );
    } finally {
      setBusy(false);
    }
  }
  return (
    <Screen
      title="Your profile"
      subtitle="Account details and session management."
    >
      <View style={ui.card}>
        {[
          ["Name", user?.name],
          ["Email", user?.email],
          ["Position", user?.position || "Operator"],
        ].map(([label, value]) => (
          <View key={label} style={{ gap: 4 }}>
            <Text style={ui.subtitle}>{label}</Text>
            <Text style={ui.label}>{value}</Text>
          </View>
        ))}
        <Feedback error={error} />
        <Button
          title={busy ? "Signing out…" : "Sign out"}
          disabled={busy}
          onPress={() => void logout()}
        />
      </View>
    </Screen>
  );
}
