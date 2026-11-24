<?php

namespace App\Support;

/**
 * Knowledge base for the platform assistant, ported from src/lib/assistant-knowledge.ts.
 */
class AssistantKnowledge
{
    public const ENTRIES = [
        [
            'id' => 'activities-ideas-ar',
            'locale' => 'ar',
            'question' => 'كيف أحصل على أفكار أنشطة طلابية؟',
            'answer' => 'يمكنك تصفح المكتبة الإبداعية للاطلاع على أفكار الأنشطة، أو طلب مقترحات من قسم المساعد الذكي، أو مراجعة أحدث الأنشطة والأخبار الموجودة في الصفحة الرئيسية.',
            'keywords' => ['أفكار', 'أنشطة', 'مبتكرة', 'اقتراح', 'إبداع'],
        ],
        [
            'id' => 'activity-plan-ar',
            'locale' => 'ar',
            'question' => 'كيف أنشئ خطة نشاط؟',
            'answer' => 'ابدأ بفكرة النشاط، ثم حدّد الأهداف والفئة المستهدفة والجدول الزمني والموارد المطلوبة. بعد ذلك انتقل إلى التنفيذ ثم التوثيق والتقرير وملف الإنجاز ضمن رحلة النشاط الطلابي.',
            'keywords' => ['خطة', 'نشاط', 'إعداد', 'تخطيط', 'تنفيذ'],
        ],
        [
            'id' => 'support-ar',
            'locale' => 'ar',
            'question' => 'كيف أتواصل مع الدعم؟',
            'answer' => 'يمكنك التواصل عبر صفحة الدعم والمساعدة أو من خلال البريد support@platform.edu.sa أو الهاتف 055343822، كما يمكنك إرسال نموذج الدعم وسيصل مباشرة إلى إشعارات لوحة التحكم.',
            'keywords' => ['دعم', 'تواصل', 'مساعدة', 'اتصال', 'مشكلة'],
        ],
        [
            'id' => 'libraries-ar',
            'locale' => 'ar',
            'question' => 'ما الفرق بين المكتبة المرجعية والمكتبة الإبداعية؟',
            'answer' => 'المكتبة المرجعية مخصصة للأدلة واللوائح والنماذج المعتمدة، بينما المكتبة الإبداعية تحتوي على أفكار الأنشطة والقوالب والموارد القابلة للتخصيص والمبادرات التربوية.',
            'keywords' => ['المكتبة', 'المرجعية', 'الإبداعية', 'أدلة', 'قوالب'],
        ],
        [
            'id' => 'subscriptions-ar',
            'locale' => 'ar',
            'question' => 'ما هي الباقات المتوفرة؟',
            'answer' => 'تتوفر باقات للأفراد وباقات للمؤسسات والمدارس. تتضمن الخيارات المجانية والأساسية والاحترافية، ويمكنك طلب عرض سعر للباقات المؤسسية من قسم الاشتراكات.',
            'keywords' => ['باقات', 'اشتراكات', 'أسعار', 'مؤسسات', 'أفراد'],
        ],
        [
            'id' => 'portfolio-ar',
            'locale' => 'ar',
            'question' => 'ما هو ملف الإنجاز؟',
            'answer' => 'ملف الإنجاز هو السجل الذي يحفظ إنجازات الطالب أو المعلم أو المدرسة، ويجمع الأنشطة والتقارير والشواهد والصور والنتائج في مكان واحد.',
            'keywords' => ['ملف', 'إنجاز', 'شواهد', 'توثيق', 'تقارير'],
        ],
        [
            'id' => 'news-ar',
            'locale' => 'ar',
            'question' => 'كيف أتابع أخبار المنصة؟',
            'answer' => 'يمكنك زيارة صفحة الأخبار لمتابعة أحدث القصص والفعاليات والمبادرات المدرسية، كما تظهر أبرز الأخبار في الصفحة الرئيسية ضمن قسم أخبار النشاط الطلابي.',
            'keywords' => ['أخبار', 'منصة', 'فعاليات', 'قصص', 'مبادرات'],
        ],
        [
            'id' => 'activities-ideas-en',
            'locale' => 'en',
            'question' => 'How can I get student activity ideas?',
            'answer' => 'You can browse the Creative Library for activity ideas, ask the assistant for suggestions, or review the latest activities and news featured on the homepage.',
            'keywords' => ['ideas', 'activities', 'creative', 'suggest', 'innovation'],
        ],
        [
            'id' => 'activity-plan-en',
            'locale' => 'en',
            'question' => 'How do I create an activity plan?',
            'answer' => 'Start with the activity idea, define goals, target audience, timeline, and required resources. Then move through execution, documentation, reporting, and portfolio stages.',
            'keywords' => ['plan', 'activity', 'planning', 'execution', 'report'],
        ],
        [
            'id' => 'support-en',
            'locale' => 'en',
            'question' => 'How do I contact support?',
            'answer' => 'You can contact support through the Support page, by email at support@platform.edu.sa, by phone at 055343822, or by submitting the support form, which creates a dashboard notification.',
            'keywords' => ['support', 'contact', 'help', 'issue', 'email'],
        ],
        [
            'id' => 'libraries-en',
            'locale' => 'en',
            'question' => 'What is the difference between the Reference and Creative libraries?',
            'answer' => 'The Reference Library contains guides, regulations, and official templates, while the Creative Library focuses on activity ideas, customizable resources, educational initiatives, and plan templates.',
            'keywords' => ['library', 'reference', 'creative', 'guides', 'templates'],
        ],
        [
            'id' => 'subscriptions-en',
            'locale' => 'en',
            'question' => 'What subscription plans are available?',
            'answer' => 'The platform offers plans for individuals as well as institutions and schools, including free, basic, and professional tiers, plus enterprise quote requests.',
            'keywords' => ['plans', 'subscription', 'pricing', 'institution', 'individual'],
        ],
        [
            'id' => 'portfolio-en',
            'locale' => 'en',
            'question' => 'What is the portfolio?',
            'answer' => 'The portfolio is a structured record that stores achievements, activity evidence, reports, photos, and outcomes for students, teachers, or schools in one place.',
            'keywords' => ['portfolio', 'evidence', 'documentation', 'reports', 'achievements'],
        ],
        [
            'id' => 'news-en',
            'locale' => 'en',
            'question' => 'How can I follow platform news?',
            'answer' => 'Visit the News page to follow the latest stories, school initiatives, and events, and check the homepage news section for highlighted updates.',
            'keywords' => ['news', 'events', 'stories', 'initiatives', 'updates'],
        ],
    ];

    public static function normalize(string $input): string
    {
        $text = mb_strtolower($input);
        $text = preg_replace('/[؟?.,!؛:()]/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    public static function find(string $question, string $locale): ?array
    {
        $normalized = self::normalize($question);
        $tokens = array_values(array_filter(explode(' ', $normalized), fn ($t) => $t !== ''));

        $best = null;
        $bestScore = 0;

        foreach (self::ENTRIES as $entry) {
            if ($entry['locale'] !== $locale) {
                continue;
            }

            $score = 0;
            foreach ($entry['keywords'] as $keyword) {
                $normKeyword = self::normalize($keyword);
                if (str_contains($normalized, $normKeyword) || in_array($normKeyword, $tokens, true)) {
                    $score++;
                }
            }

            // Stable sort semantics of the original: the first entry with the highest score wins.
            if ($score > $bestScore) {
                $best = $entry;
                $bestScore = $score;
            }
        }

        return $bestScore > 0 ? $best : null;
    }
}
