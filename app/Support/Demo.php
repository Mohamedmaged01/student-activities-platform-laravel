<?php

namespace App\Support;

/**
 * Static demo content ported from src/lib/constants.ts.
 */
class Demo
{
    public const ACTIVITIES = [
        [
            'id' => 1,
            'title' => 'معرض الابتكار الطلابي',
            'category' => 'تقنية وابتكار',
            'categoryColor' => 'bg-teal-500',
            'school' => 'مدرسة الأندلس',
            'date' => '2025/05/20',
            'description' => 'معرض يعرض ابتكارات الطلاب التقنية والعلمية في بيئة تفاعلية محفزة',
            'image' => 'https://images.pexels.com/photos/8926838/pexels-photo-8926838.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=400&w=600',
            'status' => 'MOCK',
        ],
        [
            'id' => 2,
            'title' => 'بطولة كرة القدم',
            'category' => 'رياضة',
            'categoryColor' => 'bg-blue-500',
            'school' => 'مدرسة الملك فهد',
            'date' => '2025/05/18',
            'description' => 'بطولة رياضية بين المدارس لتعزيز روح المنافسة والعمل الجماعي',
            'image' => 'https://images.pexels.com/photos/38116744/pexels-photo-38116744.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=400&w=600',
            'status' => 'MOCK',
        ],
        [
            'id' => 3,
            'title' => 'مسابقة الفنون التشكيلية',
            'category' => 'فنون وإبداع',
            'categoryColor' => 'bg-purple-500',
            'school' => 'مدرسة البيان',
            'date' => '2025/05/15',
            'description' => 'مسابقة فنية تهدف إلى اكتشاف المواهب الإبداعية وتنميتها',
            'image' => 'https://images.pexels.com/photos/33997126/pexels-photo-33997126.jpeg?auto=compress&cs=tinysrgb&fit=crop&h=400&w=600',
            'status' => 'MOCK',
        ],
    ];

    public const STATS = [
        ['label' => 'مدرسة ومؤسسة', 'value' => '+10K', 'icon' => 'school'],
        ['label' => 'مستخدم مستفيد', 'value' => '+500K', 'icon' => 'users'],
        ['label' => 'مشاركة طلابية', 'value' => '+1M', 'icon' => 'trophy'],
    ];

    public const NEWS = [
        [
            'slug' => 'innovation-week-launch',
            'title' => 'انطلاق أسبوع الابتكار الطلابي في مدارس التعليم العام',
            'summary' => 'برامج تفاعلية ومشاريع تطبيقية لتعزيز ثقافة الابتكار والبحث العلمي بين الطلاب والطالبات.',
            'excerpt' => 'أطلقت مجموعة من المدارس أسبوع الابتكار الطلابي عبر سلسلة من المعارض والورش والتجارب العملية التي تركز على التفكير التصميمي، والعمل الجماعي، وتحويل الأفكار إلى نماذج أولية قابلة للتطوير.',
            'category' => 'أخبار الأنشطة',
            'categoryColor' => 'bg-teal-500',
            'school' => 'إدارة تعليم الرياض',
            'date' => '2025/05/24',
            'readTime' => '3 دقائق',
            'image' => '/images/news-innovation.jpg',
            'featured' => true,
            'status' => 'MOCK',
        ],
        [
            'slug' => 'volunteer-campaign-success',
            'title' => 'حملة تطوعية مدرسية لدعم المبادرات المجتمعية تحقق تفاعلًا واسعًا',
            'summary' => 'مشاركة طلابية مميزة في مبادرات خدمة المجتمع وغرس قيم المسؤولية والانتماء.',
            'excerpt' => 'شهدت الحملة التطوعية المدرسية مشاركة واسعة من الطلاب والمعلمين من خلال توزيع مواد تعليمية وتنظيم مبادرات داعمة للأسر والطلبة، في تجربة عززت روح العطاء والعمل الجماعي.',
            'category' => 'مبادرات مجتمعية',
            'categoryColor' => 'bg-sky-500',
            'school' => 'مدرسة النخبة الأهلية',
            'date' => '2025/05/21',
            'readTime' => '4 دقائق',
            'image' => '/images/news-volunteer.jpg',
            'featured' => false,
            'status' => 'MOCK',
        ],
        [
            'slug' => 'morning-assembly-excellence',
            'title' => 'الاصطفاف الصباحي يتحول إلى منصة لعرض الإنجازات الطلابية',
            'summary' => 'تكريم المتميزين وعرض مبادرات الطلاب ضمن فقرات صباحية أكثر حيوية وإلهامًا.',
            'excerpt' => 'طورت بعض المدارس برامج الاصطفاف الصباحي لتشمل عرض قصص النجاح، وتقديم رسائل توعوية، وإتاحة مساحة للطلاب لعرض أعمالهم ومشاريعهم أمام المجتمع المدرسي.',
            'category' => 'الحياة المدرسية',
            'categoryColor' => 'bg-amber-500',
            'school' => 'مجمع الريادة التعليمي',
            'date' => '2025/05/19',
            'readTime' => '2 دقائق',
            'image' => '/images/news-assembly.jpg',
            'featured' => false,
            'status' => 'MOCK',
        ],
        [
            'slug' => 'creative-classroom-showcase',
            'title' => 'معرض الفصول الإبداعية يبرز مواهب الطلاب في الفنون والعلوم',
            'summary' => 'مشروعات متنوعة تجمع بين التعلم النشط والتعبير الإبداعي داخل البيئة المدرسية.',
            'excerpt' => 'استعرض الطلاب أعمالًا فنية وعلمية وتقنية ضمن معرض تربوي يهدف إلى إبراز المواهب وتحفيز التعلم بالممارسة، مع حضور لافت من أولياء الأمور والهيئة التعليمية.',
            'category' => 'معارض مدرسية',
            'categoryColor' => 'bg-purple-500',
            'school' => 'مدرسة البيان النموذجية',
            'date' => '2025/05/16',
            'readTime' => '3 دقائق',
            'image' => '/images/news-creative.jpg',
            'featured' => false,
            'status' => 'MOCK',
        ],
    ];

    public static function activity(string $id): ?array
    {
        foreach (self::ACTIVITIES as $activity) {
            if ((string) $activity['id'] === $id) {
                return $activity;
            }
        }

        return null;
    }

    public static function news(string $slug): ?array
    {
        foreach (self::NEWS as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function featuredNews(): array
    {
        foreach (self::NEWS as $item) {
            if ($item['featured']) {
                return $item;
            }
        }

        return self::NEWS[0];
    }
}
