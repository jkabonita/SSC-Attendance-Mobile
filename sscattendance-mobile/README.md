# SSC Attendance client

Expo SDK 53, React Native, Expo Router, and TypeScript. Supports a mobile interface and a web export backed by the API in [../sscattendance](../sscattendance).

Use Node.js 22 or newer. Follow the [full setup guide](../README.md), then:

~~~sh
npm ci
# Copy .env.example to .env and set EXPO_PUBLIC_API_URL.
npm run web
~~~

Available checks: `npm run typecheck`, `npm run lint`, `npx expo install --check`, and `npm run build:web`. Format application sources with `npm run format`.

Remembered sessions use SecureStore on native devices and local storage on web. Non-remembered sessions stay in memory and are cleared on restart. Never put backend passwords or secrets in EXPO_PUBLIC variables.

`metro.config.js` adapts query-string 10's default export for Expo Router 5. Keep this adapter covered by the web export when updating dependencies. Remaining SDK/toolchain audit findings are recorded in [verification notes](../docs/VERIFICATION.md).
