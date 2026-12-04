import { Platform } from "react-native";

export const API_BASE_URL = (
  process.env.EXPO_PUBLIC_API_URL ||
  (Platform.OS === "android" ? "http://10.0.2.2:8080" : "http://localhost:8080")
).replace(/\/+$/, "");

let bearerToken: string | null = null;
let unauthorized: (() => void) | null = null;

export function configureSession(
  token: string | null,
  onUnauthorized?: () => void,
) {
  bearerToken = token;
  unauthorized = onUnauthorized ?? null;
}

export async function apiFetch(endpoint: string, options: RequestInit = {}) {
  const controller = new AbortController();
  const cancel = () => controller.abort();
  options.signal?.addEventListener("abort", cancel, { once: true });
  if (options.signal?.aborted) controller.abort();
  const timeout = setTimeout(cancel, 15000);
  const headers = new Headers(options.headers);
  headers.set("Accept", "application/json");
  if (bearerToken) headers.set("Authorization", "Bearer " + bearerToken);
  try {
    const response = await fetch(API_BASE_URL + endpoint, {
      ...options,
      headers,
      credentials: "omit",
      signal: controller.signal,
    });
    if (response.status === 401 && bearerToken) unauthorized?.();
    return response;
  } catch (error) {
    if (options.signal?.aborted) throw error;
    throw new Error(
      "Unable to reach the attendance server. Check your connection and try again.",
    );
  } finally {
    clearTimeout(timeout);
    options.signal?.removeEventListener("abort", cancel);
  }
}

export async function apiRequest<T>(
  endpoint: string,
  options: RequestInit = {},
): Promise<T> {
  const response = await apiFetch(endpoint, options);
  const data = await response.json().catch(() => null);
  if (!response.ok || !data) {
    const validation =
      data?.messages &&
      Object.values(data.messages).filter((v) => typeof v === "string");
    throw new Error(
      validation?.join(" ") ||
        data?.message ||
        data?.error ||
        "The request could not be completed.",
    );
  }
  return data as T;
}

export function jsonBody(value: unknown): RequestInit {
  return {
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(value),
  };
}
