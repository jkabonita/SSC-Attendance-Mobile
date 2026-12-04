import React, { useEffect, useState } from "react";
import { View } from "react-native";
import { useSystemSettings } from "../../context/SystemSettingsContext";
import { apiRequest, jsonBody } from "../../constants/api";
import {
  Button,
  Feedback,
  Field,
  Screen,
  ui,
} from "../../components/AttendanceUI";

export default function SettingsScreen() {
  const { settings, refreshSettings } = useSystemSettings();
  const [name, setName] = useState(settings.systemName);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [message, setMessage] = useState("");
  useEffect(() => {
    setName(settings.systemName);
  }, [settings.systemName]);
  async function save() {
    if (busy) return;
    if (!name.trim() || name.trim().length > 100) {
      setError("Enter a system name of 1–100 characters.");
      return;
    }
    setBusy(true);
    setError("");
    setMessage("");
    try {
      await apiRequest("/api/settings/system-name", {
        method: "POST",
        ...jsonBody({ system_name: name.trim() }),
      });
      await refreshSettings();
      setMessage("System name updated.");
    } catch (error) {
      setError(
        error instanceof Error ? error.message : "Unable to save settings.",
      );
    } finally {
      setBusy(false);
    }
  }
  return (
    <Screen
      title="System settings"
      subtitle="Update the system name shown across the app."
    >
      <View style={ui.card}>
        <Field
          label="System name"
          value={name}
          onChangeText={setName}
          maxLength={100}
        />
        <Feedback error={error} message={message} />
        <Button
          title={busy ? "Saving…" : "Save changes"}
          disabled={busy}
          onPress={() => void save()}
        />
      </View>
    </Screen>
  );
}
