const { getDefaultConfig } = require('expo/metro-config');
const path = require('node:path');

const config = getDefaultConfig(__dirname);
const compatibilityPath = path.resolve(__dirname, 'lib/query-string-compat.js');

// Keep Router 5's import shape while using the maintained query-string package.
config.resolver.resolveRequest = (context, moduleName, platform) => {
  if (moduleName === 'query-string' && context.originModulePath !== compatibilityPath) {
    return { type: 'sourceFile', filePath: compatibilityPath };
  }
  return context.resolveRequest(context, moduleName, platform);
};
module.exports = config;
