# Client: SSC Attendance Mobile

The Expo SDK 53 client is built with React Native, TypeScript, and Expo Router. It supports native iOS/Android development and a browser-based web build, using the API in [`../sscattendance/`](../sscattendance/).

For full setup, API, security, and deployment guidance, see the [root README](../README.md).

## Quick start

Requires Node.js 22 or newer. From this directory:

```sh
npm ci
```

Copy `.env.example` to `.env` and set `EXPO_PUBLIC_API_URL` to the backend origin, then choose a target:

```sh
npm run web       # browser
npm run android   # Android
npm run ios       # iOS; requires macOS and Xcode
```

Use `http://10.0.2.2:8080` for the Android emulator. A physical device needs a reachable LAN address or an HTTPS backend. Browser builds may also require adding their origin to the backend's `CORS_ALLOWED_ORIGINS` setting.

## Checks and scripts

```sh
npm run typecheck
npm run lint
npx expo install --check
npm run build:web
npm run format
```

Remembered sessions use SecureStore on native devices and local storage on web. Non-remembered sessions remain in memory and are cleared when the app restarts. Values prefixed with `EXPO_PUBLIC_` are included in the client bundle; never store passwords, database credentials, or private keys there.

The Metro adapter in `metro.config.js` supports the `query-string` 10 import shape used by Expo Router 5. Run the web export after changing Expo, Metro, or query-string dependencies.
