# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-11-15

### Added
- **Core HTML Cleaning Functionality**: Complete HTML cleaning pipeline with 9 processing steps
- **File Processing Support**: `cleanFile()` method for file-based operations
- **Environment-Based Debug Control**: Smart debug output using `APP_DEBUG` and `APP_ENV`
- **Comprehensive API**: 7 public individual processing methods for custom workflows
- **Unit Test Suite**: 23 test methods with 100% core functionality coverage
- **Composer Package Structure**: Full Composer support with PSR-4 autoloading
- **Documentation**: Complete English and Chinese documentation
- **Configuration Options**: Environment variables for custom behavior
- **External Link Detection**: Automatic `target="_blank"` for external links
- **Tag Link System**: Automatic keyword linking with custom configurations

### Changed
- **Optimized Performance**: Efficient regex patterns and single-pass processing
- **Improved Error Handling**: Comprehensive exception handling for file operations
- **Enhanced Code Quality**: PSR standards compliance and improved code structure
- **Better Memory Management**: Optimized for large file processing
- **Updated Dependencies**: PHPUnit 7.5 for PHP 7.2+ compatibility

### Fixed
- **Debug Output Control**: Fixed environment variable precedence logic
- **Attribute Processing**: Improved unified attribute processing algorithm
- **Tag Structure**: Enhanced tag simplification and empty tag removal
- **Whitespace Handling**: Better whitespace normalization and cleaning
- **Code Block Preservation**: Improved pre tag processing with language support

### Security
- **Input Validation**: File existence checks and error handling
- **Safe Processing**: Preserves content integrity during cleaning
- **Environment Isolation**: Secure environment variable handling

## [0.0.1] - 2025-11-01

### Added
- Initial release with core cleaning functionality
- Basic HTML cleaning features
- File processing capabilities
- Tag link functionality