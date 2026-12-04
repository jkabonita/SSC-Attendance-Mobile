import React, {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useState,
} from "react";
import { apiRequest } from "../constants/api";

interface SystemSettings {
  systemName: string;
  logo: string | null;
}
const defaults: SystemSettings = {
  systemName: "SSC Attendance System",
  logo: null,
};
const SettingsContext = createContext({
  settings: defaults,
  refreshSettings: async () => {},
});
export const useSystemSettings = () => useContext(SettingsContext);
export function SystemSettingsProvider({
  children,
}: {
  children: React.ReactNode;
}) {
  const [settings, setSettings] = useState(defaults);
  const refreshSettings = useCallback(async () => {
    try {
      const result = await apiRequest<{
        system_name: string;
        logo: string | null;
      }>("/api/settings");
      setSettings({
        systemName: result.system_name || defaults.systemName,
        logo: result.logo,
      });
    } catch {
      /* The app remains usable with the local default branding. */
    }
  }, []);
  useEffect(() => {
    void refreshSettings();
  }, [refreshSettings]);
  return (
    <SettingsContext.Provider value={{ settings, refreshSettings }}>
      {children}
    </SettingsContext.Provider>
  );
}
