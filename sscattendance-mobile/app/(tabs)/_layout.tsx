import { Tabs } from "expo-router";
import { FontAwesome } from "@expo/vector-icons";
import { SafeAreaView } from "react-native-safe-area-context";

export default function TabLayout() {
  return (
    <SafeAreaView edges={["top", "left", "right"]} style={{ flex: 1 }}>
      <Tabs
        screenOptions={{
          headerShown: false,
          tabBarLabelPosition: "below-icon",
          tabBarLabelStyle: { fontSize: 10 },
          tabBarStyle: { height: 64, paddingTop: 6, paddingBottom: 6 },
          tabBarActiveTintColor: "#2563eb",
          tabBarInactiveTintColor: "#64748b",
        }}
      >
        <Tabs.Screen
          name="index"
          options={{
            title: "Dashboard",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="home" size={21} color={color} />
            ),
          }}
        />
        <Tabs.Screen
          name="record-attendance"
          options={{
            title: "Record",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="check-square-o" size={21} color={color} />
            ),
          }}
        />
        <Tabs.Screen
          name="view-attendance"
          options={{
            title: "Records",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="list" size={21} color={color} />
            ),
          }}
        />
        <Tabs.Screen
          name="officers"
          options={{
            title: "Officers",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="users" size={21} color={color} />
            ),
          }}
        />
        <Tabs.Screen
          name="profile"
          options={{
            title: "Profile",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="user" size={21} color={color} />
            ),
          }}
        />
        <Tabs.Screen
          name="settings"
          options={{
            title: "Settings",
            tabBarIcon: ({ color }) => (
              <FontAwesome name="cog" size={21} color={color} />
            ),
          }}
        />
      </Tabs>
    </SafeAreaView>
  );
}
