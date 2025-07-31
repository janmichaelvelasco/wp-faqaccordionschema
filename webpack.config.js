const path = require('path');
const fs = require('fs');
const glob = require('glob');
const FixStyleOnlyEntriesPlugin = require('webpack-fix-style-only-entries');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const defaultConfig = require('@wordpress/scripts/config/webpack.config.js');

// Dynamically generate JS entries
const jsFiles = glob.sync('./src/js/**/*.js');

const jsEntries = jsFiles.reduce((entries, filePath) => {
  const fileName = path.basename(filePath, '.js');
  entries[`js/${fileName}`] = path.resolve(__dirname, filePath);
  return entries;
}, {});

// Add static CSS entry
const entries = {
  'css/style': path.resolve(__dirname, 'src/scss/index.scss'),
  ...jsEntries
};

module.exports = {
  ...defaultConfig,
  entry: entries,
  output: {
    filename: '[name].js',
    path: path.resolve(__dirname, 'build'),
  },
  plugins: [
    ...defaultConfig.plugins,
    new FixStyleOnlyEntriesPlugin(),
    new MiniCssExtractPlugin(),
  ],
};
