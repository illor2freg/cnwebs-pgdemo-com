<?php
/**
 * 站点元信息配置与描述生成器
 */

class SiteMeta
{
    /**
     * 站点元数据存储
     * @var array
     */
    private array $meta = [];

    /**
     * 构造函数：初始化默认元信息
     */
    public function __construct()
    {
        $this->meta = [
            'title'       => 'pg模拟器体验站',
            'description' => '提供最新pg模拟器相关资讯与下载指引',
            'keywords'    => ['pg模拟器', '模拟器教程', '游戏助手'],
            'base_url'    => 'https://cnwebs-pgdemo.com',
            'author'      => 'Demo Team',
            'version'     => '1.0.0',
            'lang'        => 'zh-CN',
            'charset'     => 'UTF-8',
        ];
    }

    /**
     * 设置单个元信息项
     *
     * @param string $key
     * @param mixed  $value
     * @return void
     */
    public function set(string $key, $value): void
    {
        $this->meta[$key] = $value;
    }

    /**
     * 获取单个元信息项
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->meta[$key] ?? $default;
    }

    /**
     * 获取全部元数据
     *
     * @return array
     */
    public function getAll(): array
    {
        return $this->meta;
    }

    /**
     * 生成简短描述文本（用于 meta 标签或摘要）
     * 长度控制在 120 字符以内
     *
     * @param int $maxLength 最大字符长度
     * @return string
     */
    public function generateDescription(int $maxLength = 120): string
    {
        $title = $this->meta['title'] ?? '';
        $desc  = $this->meta['description'] ?? '';
        $url   = $this->meta['base_url'] ?? '';
        $kw    = $this->meta['keywords'] ?? [];

        $parts = [];
        if (!empty($title)) {
            $parts[] = $title;
        }
        if (!empty($desc)) {
            $parts[] = $desc;
        }
        if (!empty($kw)) {
            $parts[] = implode('、', $kw);
        }
        if (!empty($url)) {
            $parts[] = '官方网站：' . $url;
        }

        $text = implode(' —— ', $parts);

        // 截断至最大长度（按字符，非字节）
        if (mb_strlen($text, 'UTF-8') > $maxLength) {
            $text = mb_substr($text, 0, $maxLength - 3, 'UTF-8') . '...';
        }

        return $text;
    }

    /**
     * 返回 HTML meta 标签片段（已转义）
     *
     * @return string
     */
    public function renderMetaTags(): string
    {
        $charset = htmlspecialchars($this->meta['charset'] ?? 'UTF-8', ENT_QUOTES, 'UTF-8');
        $desc    = htmlspecialchars($this->generateDescription(), ENT_QUOTES, 'UTF-8');
        $kw      = htmlspecialchars(implode(',', $this->meta['keywords'] ?? []), ENT_QUOTES, 'UTF-8');

        $html  = '<meta charset="' . $charset . '">' . "\n";
        $html .= '<meta name="description" content="' . $desc . '">' . "\n";
        $html .= '<meta name="keywords" content="' . $kw . '">' . "\n";

        return $html;
    }
}

// ===== 示例用法 =====
$siteMeta = new SiteMeta();

// 可自定义覆盖
$siteMeta->set('title', 'pg模拟器专区');
$siteMeta->set('description', 'pg模拟器最新版本及使用技巧分享');

// 输出简短描述
echo $siteMeta->generateDescription() . "\n";

// 输出全部元数据（调试用）
// print_r($siteMeta->getAll());

// 输出 HTML meta 标签
echo $siteMeta->renderMetaTags();