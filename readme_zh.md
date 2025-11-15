# HTML 清理工具

一个强大的PHP工具，用于清理Typora编辑器生成的HTML内容。移除多余的空格、无用属性，并优化HTML结构，同时保持内容完整性。

## 功能特性

- **移除内联样式**：清除所有内联`style`属性
- **清理Typora属性**：移除Typora特定属性，如`cid`、`mdtype`、`md-inline`等
- **优化类属性**：过滤掉`md-*`类，同时保留有用的类
- **移除空标签**：清理空的`span`和`div`标签
- **简化标签结构**：优化嵌套标签结构
- **清理空白字符**：移除多余空格并规范化空白字符
- **处理代码块**：保留语言类并移除`pre`标签中的`br`标签
- **外部链接处理**：为外部链接添加`target="_blank"`
- **自动标签链接**：自动为指定关键词添加链接
- **环境感知**：基于环境（dev、testing、prod）智能控制调试输出
- **可配置行为**：通过环境变量自定义行为

## 安装

### Composer 安装

```bash
composer require tekintian/html-cleaner
```

### 手动安装

下载包并包含自动加载器：

```php
require_once 'vendor/autoload.php';
```

## 使用方法

### 基本用法

```php
use tekintian\HtmlCleaner\HtmlCleaner;

// 清理HTML字符串
$dirtyHtml = '<p style="color: red;">内容</p>';
$cleanHtml = HtmlCleaner::clean($dirtyHtml);

// 清理HTML文件
$cleanedHtml = HtmlCleaner::cleanFile('input.html', 'output.html');
```

### 使用自定义标签链接

```php
use tekintian\HtmlCleaner\HtmlCleaner;

$tagLinks = [
    'PHP' => 'https://www.php.net/manual/en/',
    'JavaScript' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript',
    'Python' => 'https://docs.python.org/3/',
];

$cleanedHtml = HtmlCleaner::clean($html, $tagLinks);
```

### 使用独立处理方法

```php
use tekintian\HtmlCleaner\HtmlCleaner;

// 自定义处理流程
$html = HtmlCleaner::unifiedAttributeProcessing($dirtyHtml);
$html = HtmlCleaner::removeEmptyTags($html);
$html = HtmlCleaner::simplifyTags($html);
$html = HtmlCleaner::cleanWhitespace($html);

// 如果不需要特定步骤可以跳过
// $html = HtmlCleaner::removeUselessAttributes($html);
// $html = HtmlCleaner::processPreTags($html);

// 在步骤之间应用自定义处理
$html = str_replace('<br>', '<br />', $html);

$cleanedHtml = $html;
```

### 调试输出控制

```php
// 设置 APP_DEBUG 环境变量控制调试输出
putenv('APP_DEBUG=true'); // 显示调试输出
// putenv('APP_DEBUG=false'); // 不显示调试输出（默认）

// 替代方案：使用 APP_ENV 保持向后兼容
putenv('APP_ENV=dev'); // 同样显示调试输出

use tekintian\HtmlCleaner\HtmlCleaner;

$html = HtmlCleaner::clean($dirtyHtml);
// 启用调试：显示处理进度
// 禁用调试：静默操作
```

## API参考

### 主要方法

#### `HtmlCleaner::clean(string $html, array|null $tagLinks = null): string`

清理HTML内容并返回清理后的版本。

**参数：**
- `$html`：要清理的HTML内容
- `$tagLinks`：可选的标签链接配置数组 [关键词 => URL]

**返回：** 清理后的HTML内容

#### `HtmlCleaner::cleanFile(string $inputFile, string|null $outputFile = null, array|null $tagLinks = null): string`

清理HTML文件并保存结果。

**参数：**
- `$inputFile`：输入文件路径
- `$outputFile`：输出文件路径（如果为null则自动生成）
- `$tagLinks`：可选的标签链接配置数组 [关键词 => URL]

**返回：** 清理后的HTML内容

**抛出：** 如果文件操作失败则抛出异常

### 独立处理方法

#### `HtmlCleaner::unifiedAttributeProcessing(string $html): string`

以统一方式处理HTML属性（合并多个循环）。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 处理了属性的HTML内容

#### `HtmlCleaner::removeEmptyTags(string $html): string`

从HTML内容中移除空的span和div标签。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 移除了空标签的HTML内容

#### `HtmlCleaner::simplifyTags(string $html): string`

通过优化嵌套标签来简化标签结构。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 简化后的HTML内容

#### `HtmlCleaner::cleanAllTagSpaces(string $html): string`

清理HTML标签内所有多余的空格。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 清理了标签空格的HTML内容

#### `HtmlCleaner::removeUselessAttributes(string $html): string`

从HTML内容中移除无用属性。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 移除了无用属性的HTML内容

#### `HtmlCleaner::cleanWhitespace(string $html): string`

清理空白字符并规范化格式。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 清理了空白字符的HTML内容

#### `HtmlCleaner::processPreTags(string $html): string`

处理pre标签，保留语言类名并移除br标签。

**参数：**
- `$html`：要处理的HTML内容

**返回：** 处理了pre标签的HTML内容

## 处理步骤

清理器按顺序执行以下操作：

1. **统一属性处理**：合并多个属性处理循环
2. **移除空标签**：移除空的`span`和`div`标签
3. **简化标签结构**：优化嵌套标签结构
4. **清理空格**：移除标签中的多余空格
5. **移除无用属性**：消除空的和不必要的属性
6. **规范化空白字符**：清理空白字符
7. **处理Pre标签**：处理代码块和语言类
8. **处理外部链接**：为外部链接添加`target="_blank"`
9. **添加标签链接**：自动为指定关键词添加链接

## 配置

### 环境变量

- `HTML_ADD_TAG_LINK`：设置为`true`以启用自动标签链接
- `HTTP_HOST`：用于外部链接检测的当前主机（默认：'dev.tekin.cn'）

### 自定义外部链接检测

重写`getCurrentHost()`方法来自定义外部链接检测：

```php
class CustomHtmlCleaner extends HtmlCleaner {
    private static function getCurrentHost() {
        return 'your-domain.com'; // 用于外部链接检测的自定义主机
    }
}
```

## 性能

该工具针对性能进行了优化：

- **高效的正则表达式模式**：使用优化的正则表达式
- **单次处理**：尽可能合并多个操作
- **内存高效**：以最小的内存使用处理大文件

## 示例

### 清理前

```html
<h1 style="color: red; font-size: 24px;" cid="n0" mdtype="heading">
    <span style="font-weight: bold;" md-inline="plain">标题</span>
</h1>
```

### 清理后

```html
<h1>
    <strong>标题</strong>
</h1>
```

## 文件结构

```
html-cleaner/
├── HtmlCleaner.php          # 主清理类
├── index.php                # 使用示例
├── readme.md               # 英文文档
├── readme_zh.md            # 中文文档
└── tests/                  # 测试文件
    ├── 1.html              # 原始HTML文件
    ├── f1.html             # 模板文件
    ├── final_cleaned.html  # 清理后的HTML
    └── f1_final.html       # 包含清理内容的最终模板
```

## 测试

### 运行测试

项目包含全面的单元测试，以确保代码质量和功能。要运行测试：

```bash
# 安装依赖（如果尚未安装）
composer install

# 运行所有测试
./vendor/bin/phpunit tests/

# 运行特定测试文件
./vendor/bin/phpunit tests/HtmlCleanerTest.php

# 运行测试并显示详细输出
./vendor/bin/phpunit --verbose tests/
```

### 测试覆盖范围

测试套件覆盖：

- **基本HTML清理**：核心功能测试
- **调试输出控制**：基于环境的调试行为
- **独立处理方法**：每个公共方法都有专门的测试
- **文件操作**：文件输入/输出处理
- **环境变量**：基于配置的行为
- **复杂HTML结构**：高级HTML处理场景
- **错误处理**：异常和边界情况测试

### 测试环境

测试配置为在PHP 7.2+环境中运行，包括：

- **环境管理**：环境变量的正确设置和清理
- **输出缓冲**：测试调试输出行为
- **文件系统操作**：临时文件创建和清理
- **模拟数据**：包含各种HTML输入的全面测试用例

### 持续集成

要将测试集成到您的开发工作流程中：

```yaml
# GitHub Actions配置示例
name: PHP 测试
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: 设置PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '7.2'
      - name: 安装依赖
        run: composer install --prefer-dist --no-progress
      - name: 执行测试
        run: ./vendor/bin/phpunit tests/
```

### 测试示例

查看`tests/`目录以获取完整的测试实现，包括：

- `HtmlCleanerTest.php`：包含23个测试方法的主测试类
- 展示各种HTML清理场景的测试文件
- 使用独立方法的自定义处理流程示例

## 浏览器兼容性

清理后的HTML与所有现代浏览器兼容，并保持语义结构。

## SEO优势

- **减小文件大小**：更小的HTML文件加载更快
- **干净的标记**：搜索引擎能更好地理解内容结构
- **语义化HTML**：保留有意义的标签结构

## 许可证

本项目是开源的，可在MIT许可证下使用。

## 支持

如有问题和功能请求，请访问[GitHub仓库](https://github.com/tekintian/html-cleaner)。

## 贡献

欢迎贡献！请随时提交拉取请求或打开问题讨论。

## 更新日志

### 版本 1.1
- 添加了全面的英文文档
- 改进了代码注释和文档
- 增强了标签链接功能
- 更好的外部链接检测

### 版本 1.0
- 具有核心清理功能的初始版本

## 清理效果统计

**测试文件清理结果：**
- 原始文件大小：980.37 KB
- 清理后文件大小：600.32 KB  
- 大小减少：38.77%
- 移除的内联样式数量：1195个
- 移除的Typora特定属性数量：833个

## 技术特点

### 1. 智能属性过滤
- 为不同HTML标签定义允许的属性列表
- 保留必要的语义化属性
- 移除所有Typora特定的属性

### 2. 代码块保护机制
- 在清理前保存代码块内容
- 清理完成后恢复代码块
- 保持代码语法高亮和缩进

### 3. 错误处理
- 完善的异常处理机制
- 文件存在性检查
- 内存使用优化

## 适用场景

1. **Typora到Web编辑器迁移**：清理从Typora复制到Web编辑器后的HTML内容
2. **文档格式标准化**：统一不同来源的HTML格式
3. **内容优化**：减少HTML文件大小，提高加载速度
4. **SEO优化**：清理多余的HTML属性，提高搜索引擎友好度

## 注意事项

1. **备份重要文件**：清理操作会修改文件内容，建议先备份
2. **代码块保护**：确保代码块格式得到保护
3. **大文件处理**：对于非常大的HTML文件，可能需要调整PHP内存限制
4. **特殊需求**：如需保留特定样式，可以扩展类来自定义行为

## 扩展开发

工具采用模块化设计，易于扩展：

```php
// 自定义属性过滤规则
class CustomHtmlCleaner extends HtmlCleaner {
    protected static function processTagAttributes($tagContent) {
        // 添加自定义处理逻辑
        $tagContent = parent::processTagAttributes($tagContent);
        // 自定义处理
        return $tagContent;
    }
}
```

## 性能优化建议

1. 对于大量文件，使用批量处理模式
2. 根据实际需求调整清理选项，避免过度清理
3. 对于性能敏感的应用，可以考虑缓存清理结果