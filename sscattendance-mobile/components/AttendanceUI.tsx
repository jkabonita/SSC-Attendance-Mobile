import React from "react";
import {
  ActivityIndicator,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
  type TextInputProps,
} from "react-native";
import { Image } from "expo-image";
import { useSystemSettings } from "../context/SystemSettingsContext";

export const palette = {
  blue: "#2563eb",
  ink: "#172554",
  muted: "#64748b",
  border: "#e2e8f0",
  background: "#f8fafc",
};
export const ui = StyleSheet.create({
  screen: { flex: 1, backgroundColor: palette.background },
  content: {
    width: "100%",
    maxWidth: 900,
    alignSelf: "center",
    padding: 20,
    gap: 16,
    paddingBottom: 36,
  },
  title: { fontSize: 28, fontWeight: "700", color: palette.ink },
  subtitle: { color: palette.muted, fontSize: 14, lineHeight: 21 },
  card: {
    backgroundColor: "#fff",
    borderWidth: 1,
    borderColor: palette.border,
    padding: 20,
    borderRadius: 16,
    gap: 12,
  },
  row: {
    flexDirection: "row",
    alignItems: "center",
    gap: 12,
    flexWrap: "wrap",
  },
  label: { fontSize: 14, color: palette.ink, fontWeight: "600" },
  input: {
    borderWidth: 1,
    borderColor: "#cbd5e1",
    borderRadius: 9,
    padding: 12,
    minHeight: 46,
    fontSize: 16,
    color: palette.ink,
    backgroundColor: "#fff",
  },
  button: {
    backgroundColor: palette.blue,
    borderRadius: 9,
    padding: 13,
    minHeight: 46,
    alignItems: "center",
    justifyContent: "center",
  },
  secondary: { backgroundColor: "#eaf0ff" },
  buttonText: { color: "#fff", fontSize: 14, fontWeight: "600" },
  error: {
    color: "#b91c1c",
    backgroundColor: "#fff1f2",
    padding: 12,
    borderRadius: 8,
  },
  success: {
    color: "#166534",
    backgroundColor: "#f0fdf4",
    padding: 12,
    borderRadius: 8,
  },
});
export function Button({
  title,
  onPress,
  disabled,
  secondary,
  danger,
}: {
  title: string;
  onPress: () => void;
  disabled?: boolean;
  secondary?: boolean;
  danger?: boolean;
}) {
  return (
    <Pressable
      accessibilityRole="button"
      accessibilityState={{ disabled: !!disabled }}
      disabled={disabled}
      onPress={onPress}
      style={[
        ui.button,
        secondary && ui.secondary,
        danger && { backgroundColor: "#be123c" },
        disabled && { opacity: 0.55 },
      ]}
    >
      <Text style={[ui.buttonText, secondary && { color: palette.blue }]}>
        {title}
      </Text>
    </Pressable>
  );
}
export function Field({ label, ...props }: TextInputProps & { label: string }) {
  return (
    <View style={{ gap: 7 }}>
      <Text style={ui.label}>{label}</Text>
      <TextInput accessibilityLabel={label} style={ui.input} {...props} />
    </View>
  );
}
export function Brand() {
  const { settings } = useSystemSettings();
  return (
    <View style={[ui.row, { marginBottom: 8 }]}>
      {settings.logo ? (
        <Image
          source={{ uri: settings.logo }}
          style={{ width: 48, height: 48 }}
          contentFit="contain"
        />
      ) : (
        <View
          style={{ borderRadius: 12, padding: 10, backgroundColor: "#eaf0ff" }}
        >
          <Text
            style={{ color: palette.blue, fontWeight: "800", fontSize: 18 }}
          >
            SSC
          </Text>
        </View>
      )}
      <Text style={{ fontSize: 17, fontWeight: "700", color: palette.ink }}>
        {settings.systemName}
      </Text>
    </View>
  );
}
export function Screen({
  title,
  subtitle,
  children,
}: {
  title: string;
  subtitle?: string;
  children: React.ReactNode;
}) {
  return (
    <ScrollView
      style={ui.screen}
      contentContainerStyle={ui.content}
      keyboardShouldPersistTaps="handled"
    >
      <Brand />
      <Text accessibilityRole="header" style={ui.title}>
        {title}
      </Text>
      {subtitle ? <Text style={ui.subtitle}>{subtitle}</Text> : null}
      {children}
    </ScrollView>
  );
}
export function Feedback({
  error,
  message,
}: {
  error?: string;
  message?: string;
}) {
  if (!error && !message) return null;
  return (
    <Text accessibilityRole="alert" style={error ? ui.error : ui.success}>
      {error || message}
    </Text>
  );
}
export function Loading() {
  return (
    <ActivityIndicator
      accessibilityLabel="Loading records"
      color={palette.blue}
      style={{ margin: 24 }}
    />
  );
}
export const statuses = ["Present", "Absent", "Late", "Excused"] as const;
export interface Officer {
  id: number;
  name: string;
  position: string;
  program_year_section: string;
  profile_photo?: string | null;
  status: string | null;
}
export function StatusBadge({ status }: { status: string | null }) {
  const color =
    (
      {
        Present: "#15803d",
        Absent: "#b91c1c",
        Late: "#a16207",
        Excused: "#6d28d9",
      } as Record<string, string>
    )[status || ""] || palette.muted;
  return (
    <Text style={{ color, fontSize: 12, fontWeight: "600" }}>
      {status || "Not recorded"}
    </Text>
  );
}
export function OfficerDetails({ officer }: { officer: Officer }) {
  return (
    <View style={[ui.row, { flexWrap: "nowrap" }]}>
      {officer.profile_photo ? (
        <Image
          source={{ uri: officer.profile_photo }}
          style={{ height: 48, width: 48, borderRadius: 24 }}
          cachePolicy="memory-disk"
        />
      ) : (
        <View
          style={{
            height: 48,
            width: 48,
            borderRadius: 24,
            backgroundColor: "#eaf0ff",
            justifyContent: "center",
            alignItems: "center",
          }}
        >
          <Text style={{ color: palette.blue, fontWeight: "700" }}>
            {officer.name.slice(0, 1)}
          </Text>
        </View>
      )}
      <View style={{ flex: 1, gap: 3 }}>
        <Text style={ui.label}>{officer.name}</Text>
        <Text style={ui.subtitle}>
          {officer.position} · {officer.program_year_section}
        </Text>
        <StatusBadge status={officer.status} />
      </View>
    </View>
  );
}
