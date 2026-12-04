// Expo Router 5 expects named CommonJS exports; current query-string uses a default export.
import queryString from 'query-string';

export const { parse, stringify, parseUrl, stringifyUrl, pick, exclude } = queryString;
export default queryString;
