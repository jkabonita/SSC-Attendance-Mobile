import React, { useMemo, useState } from "react";
import { FlatList, Switch, Text, View } from "react-native";
import {
  Brand,
  Button,
  Feedback,
  Field,
  Loading,
  OfficerDetails,
  ui,
  type Officer,
} from "../../components/AttendanceUI";
import { useApiResource } from "../../hooks/useApiResource";
import { apiRequest, jsonBody } from "../../constants/api";

export default function ViewAttendanceScreen() {
  const [date, setDate] = useState("");
  const [filterDate, setFilterDate] = useState("");
  const { data, error, loading, refreshing, refresh } = useApiResource<{
    officers: Officer[];
  }>(
    "/api/attendance/view" +
      (filterDate ? "?date=" + encodeURIComponent(filterDate) : ""),
  );
  const [selected, setSelected] = useState<number[]>([]);
  const [busy, setBusy] = useState(false);
  const [failure, setFailure] = useState("");
  const [message, setMessage] = useState("");
  const selectedSet = useMemo(() => new Set(selected), [selected]);
  async function clear() {
    if (!selected.length || busy || filterDate) return;
    setBusy(true);
    setFailure("");
    try {
      await apiRequest("/api/attendance/clear", {
        method: "POST",
        ...jsonBody({ officer_ids: selected }),
      });
      setSelected([]);
      setMessage("Selected statuses for today cleared.");
      await refresh();
    } catch (error) {
      setFailure(
        error instanceof Error ? error.message : "Unable to clear attendance.",
      );
    } finally {
      setBusy(false);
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
            Attendance records
          </Text>
          <Text style={ui.subtitle}>
            View today or enter a historical date. Clearing affects only today.
          </Text>
          <Field
            label="Event date (YYYY-MM-DD)"
            value={date}
            onChangeText={setDate}
            placeholder="Leave blank for today"
          />
          <View style={ui.row}>
            <Button
              title="Apply date"
              onPress={() => {
                setSelected([]);
                setFilterDate(date.trim());
              }}
            />
            <Button
              title="Today"
              secondary
              onPress={() => {
                setDate("");
                setFilterDate("");
                setSelected([]);
              }}
            />
            {!filterDate ? (
              <Button
                title="Select all"
                secondary
                onPress={() =>
                  setSelected(
                    selected.length === data?.officers.length
                      ? []
                      : (data?.officers || []).map((item) => item.id),
                  )
                }
              />
            ) : null}
          </View>
          <Feedback error={failure || error} message={message} />
          {selected.length > 0 && !filterDate ? (
            <Button
              title={
                busy
                  ? "Clearing…"
                  : "Clear selected statuses (" + selected.length + ")"
              }
              danger
              disabled={busy}
              onPress={() => void clear()}
            />
          ) : null}
          {loading ? <Loading /> : null}
        </View>
      }
      ListEmptyComponent={
        !loading ? (
          <Text style={ui.subtitle}>No officers are available.</Text>
        ) : null
      }
      renderItem={({ item }) => (
        <View style={[ui.card, { flexDirection: "row", alignItems: "center" }]}>
          <View style={{ flex: 1 }}>
            <OfficerDetails officer={item} />
          </View>
          {!filterDate ? (
            <Switch
              accessibilityLabel={"Select " + item.name}
              value={selectedSet.has(item.id)}
              onValueChange={(checked) =>
                setSelected((previous) =>
                  checked
                    ? [...previous, item.id]
                    : previous.filter((id) => id !== item.id),
                )
              }
            />
          ) : null}
        </View>
      )}
    />
  );
}
