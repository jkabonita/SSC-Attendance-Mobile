import React, { useState } from "react";
import { FlatList, Text, View } from "react-native";
import {
  Brand,
  Button,
  Feedback,
  Loading,
  OfficerDetails,
  statuses,
  ui,
  type Officer,
} from "../../components/AttendanceUI";
import { useApiResource } from "../../hooks/useApiResource";
import { apiRequest, jsonBody } from "../../constants/api";

export default function RecordAttendanceScreen() {
  const { data, error, loading, refreshing, refresh } = useApiResource<{
    officers: Officer[];
  }>("/api/officers");
  const [busy, setBusy] = useState<number | null>(null);
  const [message, setMessage] = useState("");
  const [failure, setFailure] = useState("");
  async function record(id: number, status: string) {
    if (busy !== null) return;
    setBusy(id);
    setFailure("");
    setMessage("");
    try {
      await apiRequest("/api/attendance/record", {
        method: "POST",
        ...jsonBody({ officer_id: id, status }),
      });
      setMessage("Attendance recorded: " + status + ".");
      await refresh();
    } catch (error) {
      setFailure(
        error instanceof Error ? error.message : "Unable to record attendance.",
      );
    } finally {
      setBusy(null);
    }
  }
  return (
    <FlatList
      style={ui.screen}
      contentContainerStyle={ui.content}
      data={data?.officers || []}
      keyExtractor={(item) => String(item.id)}
      refreshing={refreshing}
      onRefresh={() => void refresh()}
      ListHeaderComponent={
        <View style={{ gap: 16 }}>
          <Brand />
          <Text accessibilityRole="header" style={ui.title}>
            Record attendance
          </Text>
          <Text style={ui.subtitle}>
            Choose a status for today. Previous days stay in the attendance
            history.
          </Text>
          <Feedback error={failure || error} message={message} />
          {loading ? <Loading /> : null}
        </View>
      }
      ListEmptyComponent={
        !loading ? (
          <Text style={ui.subtitle}>
            No officers yet. Add an officer to get started.
          </Text>
        ) : null
      }
      renderItem={({ item }) => (
        <View style={ui.card}>
          <OfficerDetails officer={item} />
          <View style={ui.row}>
            {statuses.map((status) => (
              <Button
                key={status}
                title={status}
                secondary={item.status !== status}
                disabled={busy !== null}
                onPress={() => void record(item.id, status)}
              />
            ))}
          </View>
        </View>
      )}
    />
  );
}
