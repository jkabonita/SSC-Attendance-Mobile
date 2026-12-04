import React, {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useState,
} from "react";
import { Platform } from "react-native";
import * as SecureStore from "expo-secure-store";
import { apiRequest, configureSession, jsonBody } from "../constants/api";

export interface User {
  id: number;
  name: string;
  email: string;
  position: string | null;
  role: string;
}
interface Session {
  token: string;
  expires_at: string;
  user: User;
}
interface AuthState {
  user: User | null;
  loading: boolean;
  signIn: (email: string, password: string, remember: boolean) => Promise<void>;
  signOut: () => Promise<void>;
}
const AuthContext = createContext<AuthState | null>(null);
const KEY = "ssc_auth_session";
async function readStored() {
  return Platform.OS === "web"
    ? (globalThis.localStorage?.getItem(KEY) ?? null)
    : SecureStore.getItemAsync(KEY);
}
async function saveStored(value: string | null) {
  if (Platform.OS === "web") {
    if (value) globalThis.localStorage?.setItem(KEY, value);
    else globalThis.localStorage?.removeItem(KEY);
  } else if (value) await SecureStore.setItemAsync(KEY, value);
  else await SecureStore.deleteItemAsync(KEY);
}

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [loading, setLoading] = useState(true);
  const clearSession = useCallback(() => {
    configureSession(null);
    setUser(null);
    void saveStored(null).catch(() => {});
  }, []);

  useEffect(() => {
    let active = true;
    (async () => {
      try {
        const stored = await readStored();
        if (!stored) return;
        const session: Session = JSON.parse(stored);
        if (!session.token || Date.parse(session.expires_at) <= Date.now()) {
          await saveStored(null);
          return;
        }
        configureSession(session.token, clearSession);
        const result = await apiRequest<{ user: User }>("/api/me");
        if (active) setUser(result.user);
      } catch {
        if (active) clearSession();
      } finally {
        if (active) setLoading(false);
      }
    })();
    return () => {
      active = false;
    };
  }, [clearSession]);

  const signIn = useCallback(
    async (email: string, password: string, remember: boolean) => {
      const session = await apiRequest<Session>("/api/login", {
        method: "POST",
        ...jsonBody({ email: email.trim(), password, remember }),
      });
      // Passwords and session tokens are never logged.
      await saveStored(remember ? JSON.stringify(session) : null);
      configureSession(session.token, clearSession);
      setUser(session.user);
    },
    [clearSession],
  );

  const signOut = useCallback(async () => {
    try {
      await apiRequest("/api/logout", { method: "POST" });
    } finally {
      clearSession();
    }
  }, [clearSession]);

  return (
    <AuthContext.Provider value={{ user, loading, signIn, signOut }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) throw new Error("AuthProvider is missing.");
  return context;
}
