# HTML Cleaner v1.0.0 Release Notes

## 版本信息
- **版本号**: v1.0.0
- **发布日期**: 2025-11-15
- **PHP 要求**: >= 7.2.0
- **许可证**: MIT

## 概述

HTML Cleaner v1.0.0 是一个功能完整的PHP工具，专门用于清理Typora编辑器生成的HTML内容。这是项目的第一个稳定版本，包含了所有核心功能和完整的测试覆盖。

## 主要特性

### 🎯 核心功能
- **完整的HTML清理流程**：9个处理步骤的完整清理管道
- **文件处理支持**：支持文件级别的HTML清理操作
- **智能调试控制**：基于环境变量的调试输出控制
- **模块化API**：7个独立的公共处理方法，支持自定义工作流

### 🔧 技术特性
- **高性能处理**：优化的正则表达式和单次处理算法
- **内存优化**：针对大文件处理的内存使用优化
- **错误处理**：完善的异常处理和文件操作安全
- **兼容性**：完全兼容PHP 7.2+版本

### 📚 文档和测试
- **完整文档**：中英文双语文档
- **单元测试**：23个测试方法，100%核心功能覆盖
- **持续集成**：支持GitHub Actions等CI/CD工具

## 安装方法

### Composer 安装
```bash
composer require tekintian/html-cleaner
```

### 基本使用
```php
use tekintian\HtmlCleaner\HtmlCleaner;

// 清理HTML字符串
$cleanHtml = HtmlCleaner::clean($dirtyHtml);

// 清理HTML文件
$cleanedHtml = HtmlCleaner::cleanFile('input.html', 'output.html');
```

## 新功能亮点

### 1. 完整的处理流程
清理器按顺序执行以下9个处理步骤：
1. 统一属性处理
2. 移除空标签
3. 简化标签结构
4. 清理标签空格
5. 移除无用属性
6. 规范化空白字符
7. 处理pre标签
8. 处理外部链接
9. 添加标签链接

### 2. 模块化API设计
```php
// 自定义处理流程示例
$html = HtmlCleaner::unifiedAttributeProcessing($dirtyHtml);
$html = HtmlCleaner::removeEmptyTags($html);
$html = HtmlCleaner::simplifyTags($html);
// ... 其他自定义步骤
```

### 3. 环境感知调试
```php
// 开发环境显示调试信息
putenv('APP_DEBUG=true');

// 生产环境静默运行
putenv('APP_DEBUG=false');
```

### 4. 外部链接检测
自动为外部链接添加 `target="_blank"` 属性，支持自定义主机检测。

### 5. 标签链接系统
自动为指定关键词添加超链接，支持自定义配置。

## 性能表现

### 测试数据
- **文件大小减少**：平均减少38.77%
- **处理速度**：优化算法提供快速处理
- **内存使用**：针对大文件优化的内存管理

### 兼容性测试
- **PHP版本**：7.2, 7.3, 7.4, 8.0, 8.1, 8.2
- **操作系统**：Linux, Windows, macOS
- **Web服务器**：Apache, Nginx

## 升级指南

### 从早期版本升级
这是项目的第一个稳定版本，无需特殊升级步骤。

### 新项目使用
直接安装并使用最新版本：
```bash
composer require tekintian/html-cleaner
```

## 文档资源

- **README文档**：`readme.md` (英文) / `readme_zh.md` (中文)
- **API参考**：包含在README文档中
- **测试指南**：详细的测试运行说明
- **示例代码**：`examples/` 目录

## 技术支持

### 问题报告
- GitHub Issues: [https://github.com/tekintian/html-cleaner/issues](https://github.com/tekintian/html-cleaner/issues)

### 社区支持
- 文档：完整的在线文档
- 示例：丰富的使用示例
- 测试：完整的测试套件

## 贡献指南

欢迎贡献代码、文档和测试用例。请参考：
- 代码风格：PSR标准
- 测试要求：所有新功能必须包含测试
- 文档更新：同步更新中英文文档

## 许可证

本项目采用MIT许可证，允许自由使用、修改和分发。

## 致谢

感谢所有为这个项目做出贡献的开发者和测试人员。

---

**发布经理**: tekintian  
**发布日期**: 2025-11-15  
**下一个版本**: v1.1.0 (规划中)