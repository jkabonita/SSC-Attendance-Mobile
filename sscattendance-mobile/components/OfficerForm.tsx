import React, { useEffect, useRef, useState } from "react";
import { Platform, View } from "react-native";
import { Image } from "expo-image";
import * as ImagePicker from "expo-image-picker";
import { router } from "expo-router";
import { Button, Feedback, Field, Loading, Screen, ui } from "./AttendanceUI";
import { API_BASE_URL, apiRequest, jsonBody } from "../constants/api";

const initial = {
  name: "",
  position: "",
  program_year_section: "",
  address: "",
  contact_number: "",
  birthdate: "",
  email: "",
};
const fields: [keyof typeof initial, string][] = [
  ["name", "Name"],
  ["position", "Position"],
  ["program_year_section", "Program, year and section"],
  ["address", "Address (optional)"],
  ["contact_number", "Contact number (optional)"],
  ["birthdate", "Birthdate YYYY-MM-DD (optional)"],
  ["email", "Email (optional)"],
];

export function OfficerForm({ id }: { id?: string }) {
  const [data, setData] = useState(initial);
  const [loading, setLoading] = useState(!!id);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [photo, setPhoto] = useState<ImagePicker.ImagePickerAsset | null>(null);
  const [existingPhoto, setExistingPhoto] = useState<string | null>(null);
  // Keep the created ID when a subsequent photo upload fails, so retry cannot duplicate officers.
  const savedId = useRef(id);
  const upload = useRef<AbortController | null>(null);
  useEffect(() => () => upload.current?.abort(), []);
  useEffect(() => {
    if (!id) return;
    const controller = new AbortController();
    apiRequest<{ officer: Record<string, string | null> }>(
      "/api/officers/" + encodeURIComponent(id),
      { signal: controller.signal },
    )
      .then((result) => {
        if (controller.signal.aborted) return;
        setData(
          Object.fromEntries(
            Object.keys(initial).map((key) => [key, result.officer[key] || ""]),
          ) as typeof initial,
        );
        if (result.officer.photo)
          setExistingPhoto(
            API_BASE_URL +
              "/uploads/" +
              encodeURIComponent(result.officer.photo),
          );
      })
      .catch((error) => {
        if (!controller.signal.aborted)
          setError(
            error instanceof Error ? error.message : "Unable to load officer.",
          );
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoading(false);
      });
    return () => controller.abort();
  }, [id]);

  async function choosePhoto() {
    try {
      const result = await ImagePicker.launchImageLibraryAsync({
        mediaTypes: ["images"],
        quality: 0.8,
      });
      if (result.canceled) return;
      const asset = result.assets[0];
      if (asset.fileSize && asset.fileSize > 5 * 1024 * 1024) {
        setError("Choose a JPEG, PNG, or WebP photo under 5 MB.");
        return;
      }
      setPhoto(asset);
      setError("");
    } catch {
      setError("Unable to open the photo library. Check photo permissions.");
    }
  }

  async function submit() {
    if (busy) return;
    if (
      data.name.trim().length < 3 ||
      !data.position.trim() ||
      !data.program_year_section.trim()
    ) {
      setError(
        "Enter a name of at least 3 characters, position, and program/section.",
      );
      return;
    }
    setBusy(true);
    setError("");
    const controller = new AbortController();
    upload.current = controller;
    try {
      const officerId = savedId.current;
      const result = await apiRequest<{ officer: { id: number } }>(
        "/api/officers" +
          (officerId ? "/" + encodeURIComponent(officerId) : ""),
        {
          method: officerId ? "PUT" : "POST",
          signal: controller.signal,
          ...jsonBody(data),
        },
      );
      savedId.current = String(result.officer.id);
      if (photo) {
        const form = new FormData();
        form.append("officer_id", savedId.current);
        if (Platform.OS === "web") {
          const blob = await fetch(photo.uri, {
            signal: controller.signal,
          }).then((response) => response.blob());
          form.append("photo", blob, photo.fileName || "officer.jpg");
        } else {
          // React Native's FormData accepts a local URI descriptor.
          form.append("photo", {
            uri: photo.uri,
            name: photo.fileName || "officer.jpg",
            type: photo.mimeType || "image/jpeg",
          } as unknown as Blob);
        }
        await apiRequest("/api/upload", {
          method: "POST",
          body: form,
          signal: controller.signal,
        });
      }
      if (!controller.signal.aborted) router.replace("/(tabs)/officers");
    } catch (error) {
      if (!controller.signal.aborted)
        setError(
          error instanceof Error ? error.message : "Unable to save officer.",
        );
    } finally {
      if (!controller.signal.aborted) setBusy(false);
    }
  }

  return (
    <Screen
      title={id ? "Edit officer" : "Add officer"}
      subtitle="Name, position, and program/section are required."
    >
      <Feedback error={error} />
      {loading ? (
        <Loading />
      ) : (
        <View style={ui.card}>
          {photo || existingPhoto ? (
            <Image
              source={{ uri: photo?.uri || existingPhoto! }}
              style={{ width: 96, height: 96, borderRadius: 48 }}
              accessibilityLabel="Officer photo preview"
            />
          ) : null}
          <Button
            title="Choose photo (optional)"
            secondary
            disabled={busy}
            onPress={() => void choosePhoto()}
          />
          {fields.map(([key, label]) => (
            <Field
              key={key}
              label={label}
              value={data[key]}
              onChangeText={(value) =>
                setData((previous) => ({ ...previous, [key]: value }))
              }
              autoCapitalize={key === "email" ? "none" : "sentences"}
              keyboardType={
                key === "email"
                  ? "email-address"
                  : key === "contact_number"
                    ? "phone-pad"
                    : "default"
              }
              maxLength={
                key === "contact_number" ? 15 : key === "email" ? 100 : 255
              }
              editable={!busy}
            />
          ))}
          <Button
            title={busy ? "Saving…" : "Save officer"}
            disabled={busy}
            onPress={() => void submit()}
          />
          <Button
            title="Cancel"
            secondary
            disabled={busy}
            onPress={() => router.replace("/(tabs)/officers")}
          />
        </View>
      )}
    </Screen>
  );
}
