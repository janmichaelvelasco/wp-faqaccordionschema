const path = require( 'path' );
const FixStyleOnlyEntriesPlugin = require( 'webpack-fix-style-only-entries' );
const MiniCssExtractPlugin = require( 'mini-css-extract-plugin' );

/**
 * WordPress Dependencies
 */
const defaultConfig = require( '@wordpress/scripts/config/webpack.config.js' );


module.exports = {
  ...defaultConfig,
  ...{
    entry: {
      'css/style': path.resolve( process.cwd(), 'src/scss', 'index.scss' ),
      'js/script': path.resolve( process.cwd(), 'src/js', 'script.js' ),
    },
    output: {
      filename: '[name].js',
      path: path.resolve(__dirname, 'build')
    },
  },
  plugins: [
    ...defaultConfig.plugins,
    new FixStyleOnlyEntriesPlugin(),
    new MiniCssExtractPlugin() 
  ],
}