<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => '欢迎来到我的博客',
                'content' => "这是我的第一篇博客文章。\n\n在这个博客中，我将分享关于Web开发、编程技巧和学习心得。\n\n感谢访问！",
                'excerpt' => '欢迎来到我的个人博客，这里将分享Web开发和编程相关内容。',
                'published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Laravel框架入门指南',
                'content' => "Laravel是一个优雅的PHP Web开发框架。\n\n## 主要特性\n- 优雅的语法\n- 强大的ORM\n- 模板引擎\n- 路由系统\n\n让我们开始学习吧！",
                'excerpt' => '介绍Laravel框架的基本概念和主要特性，帮助初学者快速入门。',
                'published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'MySQL数据库优化技巧',
                'content' => "数据库性能对Web应用至关重要。\n\n## 优化建议\n1. 使用合适的索引\n2. 避免SELECT *\n3. 合理设计表结构\n4. 使用查询缓存\n\n这些技巧可以显著提升应用性能。",
                'excerpt' => '分享MySQL数据库性能优化的实用技巧和最佳实践。',
                'published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => '前端开发趋势2024',
                'content' => "前端技术日新月异，2024年有哪些趋势？\n\n## 主要趋势\n- React 18新特性\n- Vue 3的全面普及\n- TypeScript成为标配\n- WebAssembly的应用\n\n跟上趋势，保持竞争力！",
                'excerpt' => '探讨2024年前端开发的主要趋势和技术发展方向。',
                'published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'RESTful API设计最佳实践',
                'content' => "良好的API设计对系统可维护性至关重要。\n\n## 设计原则\n- 使用合适的HTTP方法\n- 一致的命名规范\n- 合理的状态码\n- 版本控制策略\n\n遵循这些原则设计健壮的API。",
                'excerpt' => '介绍RESTful API设计的最佳实践和常见设计模式。',
                'published' => true,
                'published_at' => now()->subDays(4),
            ]
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}