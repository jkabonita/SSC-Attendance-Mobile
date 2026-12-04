import React, { useMemo, useState } from "react";
import { FlatList, Text, View } from "react-native";
import { router } from "expo-router";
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
import { apiRequest } from "../../constants/api";

export default function OfficersScreen() {
  const { data, error, loading, refreshing, refresh } = useApiResource<{
    officers: Officer[];
  }>("/api/officers");
  const [search, setSearch] = useState("");
  const [confirmId, setConfirmId] = useState<number | null>(null);
  const [busy, setBusy] = useState(false);
  const [failure, setFailure] = useState("");
  const officers = useMemo(
    () =>
      (data?.officers || []).filter((officer) =>
        officer.name.toLocaleLowerCase().includes(search.toLocaleLowerCase()),
      ),
    [data, search],
  );
  async function remove(id: number) {
    if (busy) return;
    setBusy(true);
    setFailure("");
    try {
      await apiRequest("/api/officers/" + id, { method: "DELETE" });
      setConfirmId(null);
      await refresh();
    } catch (error) {
      setFailure(
        error instanceof Error
          ? error.message
          : "Unable to delete this officer.",
      );
    } finally {
      setBusy(false);
    }
  }
  return (
    <FlatList
      style={ui.screen}
      contentContainerStyle={ui.content}
      data={officers}
      keyExtractor={(item) => String(item.id)}
      refreshing={refreshing}
      onRefresh={() => void refresh()}
      ListHeaderComponent={
        <View style={{ gap: 16 }}>
          <Brand />
          <Text accessibilityRole="header" style={ui.title}>
            Officers
          </Text>
          <Button
            title="Add officer"
            onPress={() => router.push("/add-officer")}
          />
          <Field
            label="Search officers"
            value={search}
            onChangeText={setSearch}
          />
          <Feedback error={failure || error} />
          {loading ? <Loading /> : null}
        </View>
      }
      ListEmptyComponent={
        !loading ? (
          <Text style={ui.subtitle}>No officers match your search.</Text>
        ) : null
      }
      renderItem={({ item }) => (
        <View style={ui.card}>
          <OfficerDetails officer={item} />
          {confirmId === item.id ? (
            <>
              <Text style={ui.subtitle}>
                Delete {item.name} and their attendance records? This cannot be
                undone.
              </Text>
              <View style={ui.row}>
                <Button
                  title="Confirm deletion"
                  danger
                  disabled={busy}
                  onPress={() => void remove(item.id)}
                />
                <Button
                  title="Cancel"
                  secondary
                  disabled={busy}
                  onPress={() => setConfirmId(null)}
                />
              </View>
            </>
          ) : (
            <View style={ui.row}>
              <Button
                title="Edit officer"
                secondary
                onPress={() =>
                  router.push({
                    pathname: "/edit-officer/[id]",
                    params: { id: item.id },
                  })
                }
              />
              <Button
                title="Delete officer"
                secondary
                onPress={() => setConfirmId(item.id)}
              />
            </View>
          )}
        </View>
      )}
    />
  );
}
