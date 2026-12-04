import { useCallback, useRef, useState } from "react";
import { AppState } from "react-native";
import { useFocusEffect } from "expo-router";
import { apiRequest } from "../constants/api";

/** Fetch only for the focused screen; cancel requests when leaving it. */
export function useApiResource<T>(endpoint: string) {
  const [data, setData] = useState<T | null>(null);
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const active = useRef(false);
  const inFlight = useRef<AbortController | null>(null);
  const refresh = useCallback(async () => {
    if (inFlight.current) return;
    const controller = new AbortController();
    inFlight.current = controller;
    if (active.current) setRefreshing(true);
    try {
      const value = await apiRequest<T>(endpoint, {
        signal: controller.signal,
      });
      if (active.current && !controller.signal.aborted) {
        setData(value);
        setError("");
      }
    } catch (error) {
      if (active.current && !controller.signal.aborted)
        setError(
          error instanceof Error ? error.message : "Unable to load records.",
        );
    } finally {
      if (inFlight.current === controller) inFlight.current = null;
      if (active.current && !controller.signal.aborted) {
        setLoading(false);
        setRefreshing(false);
      }
    }
  }, [endpoint]);
  useFocusEffect(
    useCallback(() => {
      active.current = true;
      void refresh();
      const interval = setInterval(() => {
        if (AppState.currentState === "active") void refresh();
      }, 30000);
      const subscription = AppState.addEventListener("change", (state) => {
        if (state === "active") void refresh();
      });
      return () => {
        active.current = false;
        clearInterval(interval);
        subscription.remove();
        inFlight.current?.abort();
        inFlight.current = null;
      };
    }, [refresh]),
  );
  return { data, error, loading, refreshing, refresh };
}
