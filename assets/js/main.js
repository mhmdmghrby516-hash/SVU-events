document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const themeToggle = document.querySelector('[data-theme-toggle]');
    const langToggle = document.querySelector('[data-lang-toggle]');
    const storedTheme = localStorage.getItem('vuevents-theme');
    const storedLang = localStorage.getItem('vuevents-lang') || 'en';

    if (storedTheme === 'dark') {
        body.classList.add('dark-mode');
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            localStorage.setItem('vuevents-theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
        });
    }

    applyLanguage(storedLang);

    if (langToggle) {
        langToggle.addEventListener('click', () => {
            const nextLang = document.documentElement.lang === 'ar' ? 'en' : 'ar';
            localStorage.setItem('vuevents-lang', nextLang);
            applyLanguage(nextLang);
        });
    }

    document.querySelectorAll('[data-back]').forEach((button) => {
        button.addEventListener('click', () => {
            window.history.length > 1 ? window.history.back() : window.location.assign('events.php');
        });
    });

    const contactForm = document.querySelector('#contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const name = contactForm.querySelector('#name').value.trim();
            const email = contactForm.querySelector('#email').value.trim();
            const message = contactForm.querySelector('#message').value.trim();
            const alertBox = document.querySelector('#contactAlert');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!name || !email || !message) {
                showAlert(alertBox, 'danger', t('Please complete all fields before sending your message.'));
                return;
            }

            if (!emailPattern.test(email)) {
                showAlert(alertBox, 'danger', t('Please enter a valid email address.'));
                return;
            }

            showAlert(alertBox, 'success', t('Your message was validated successfully. Thank you for contacting us.'));
            contactForm.reset();
        });
    }

    const shareButton = document.querySelector('[data-share]');
    if (shareButton) {
        shareButton.addEventListener('click', async () => {
            const title = shareButton.getAttribute('data-title') || document.title;
            const url = window.location.href;

            if (navigator.share) {
                await navigator.share({ title, url });
                return;
            }

            if (navigator.clipboard) {
                await navigator.clipboard.writeText(url);
                shareButton.textContent = t('Link copied');
                setTimeout(() => {
                    shareButton.innerHTML = '<i class="bi bi-share"></i> ' + t('Share');
                }, 1600);
            }
        });
    }
});

function showAlert(element, type, message) {
    if (!element) {
        return;
    }

    element.className = `alert alert-${type}`;
    element.textContent = message;
    element.classList.remove('d-none');
}

const originalTextNodes = new WeakMap();
const originalAttributes = new WeakMap();
let originalTitle = '';

const translations = {
    ar: {
        brand: 'فعاليات الجامعة',
        nav_home: 'الرئيسية',
        nav_events: 'الفعاليات',
        nav_about: 'من نحن',
        nav_contact: 'اتصل بنا',
        nav_login: 'تسجيل الدخول',
        footer_title: 'دليل فعاليات الجامعة الافتراضية',
        footer_info: 'مكان مركزي لفعاليات الجامعة وإعلاناتها وأنشطة الطلاب.',
        login_access: 'الدخول',
        login_title: 'تسجيل الدخول',
        login_help: 'أدخل حساب المدير لفتح لوحة التحكم.',
        login_username: 'اسم المستخدم',
        login_password: 'كلمة المرور',
        login_button: 'متابعة',

        'Virtual University Events Directory': 'دليل فعاليات الجامعة الافتراضية',
        'About Us | Virtual University Events Directory': 'من نحن | دليل فعاليات الجامعة الافتراضية',
        'Contact Us | Virtual University Events Directory': 'اتصل بنا | دليل فعاليات الجامعة الافتراضية',
        'Events | Virtual University Events Directory': 'الفعاليات | دليل فعاليات الجامعة الافتراضية',
        'Login | Virtual University Events Directory': 'تسجيل الدخول | دليل فعاليات الجامعة الافتراضية',
        'Event Not Found | Virtual University Events Directory': 'الفعالية غير موجودة | دليل فعاليات الجامعة الافتراضية',
        'VU Events': 'فعاليات الجامعة',
        'Home': 'الرئيسية',
        'Events': 'الفعاليات',
        'About Us': 'من نحن',
        'Contact Us': 'اتصل بنا',
        'Login': 'تسجيل الدخول',
        'Arabic': 'العربية',
        'English': 'English',
        'Toggle night mode': 'تبديل الوضع الليلي',

        'University events in one place': 'فعاليات الجامعة في مكان واحد',
        'Discover academic talks, student activities, cultural programs, and career events through one clear, searchable directory.': 'اكتشف المحاضرات الأكاديمية والأنشطة الطلابية والبرامج الثقافية وفعاليات المسار المهني من خلال دليل واضح وقابل للبحث.',
        'Search Events': 'بحث الفعاليات',
        'Browse Events': 'تصفح الفعاليات',
        'Contact the Team': 'تواصل مع الفريق',
        'Contact Team': 'تواصل مع الفريق',
        'Project Participants': 'المشاركون في المشروع',
        'Student Name 1': 'اسم الطالب 1',
        'Student Name 2': 'اسم الطالب 2',
        'Student Name 3': 'اسم الطالب 3',
        'Student Name 4': 'اسم الطالب 4',
        'Student Name 5': 'اسم الطالب 5',
        'Student Name 6': 'اسم الطالب 6',
        'ID: 000000': 'الرقم الجامعي: 000000',

        'Featured': 'مميزة',
        'Highlighted Events': 'فعاليات بارزة',
        'View All': 'عرض الكل',
        'Details': 'التفاصيل',
        'Open': 'فتح',
        'Quick Access': 'تصنيفات سريعة',
        'Culture': 'ثقافة',
        'Sports': 'رياضة',
        'Music': 'موسيقى',
        'Family': 'عائلي',
        'Student life, art, and community exchange.': 'حياة طلابية وفن وتبادل مجتمعي.',
        'Competitions, wellness, and campus challenges.': 'مسابقات وصحة وتحديات جامعية.',
        'Performances, showcases, and creative programs.': 'عروض وبرامج إبداعية.',
        'Activities for students and their supporters.': 'أنشطة للطلاب وداعميهم.',
        'Recent Events': 'أحدث الفعاليات',

        'Directory': 'الدليل',
        'All Events': 'كل الفعاليات',
        'Back': 'رجوع',
        'Search': 'بحث',
        'Title, description, location': 'العنوان أو الوصف أو المكان',
        'Category': 'التصنيف',
        'All categories': 'كل التصنيفات',
        'Date': 'التاريخ',
        'Filter': 'تصفية',
        'Clear filters': 'مسح الفلاتر',
        'No events match your filters.': 'لا توجد فعاليات تطابق خيارات البحث.',

        'The requested event could not be found.': 'تعذر العثور على الفعالية المطلوبة.',
        'Virtual campus event': 'فعالية في الحرم الافتراضي',
        'event preview': 'معاينة الفعالية',
        'Share': 'شارك',
        'Link copied': 'تم نسخ الرابط',
        'Add to Calendar': 'أضف للتقويم',
        'Book Seat': 'احجز مقعدا',
        'Related Events': 'فعاليات ذات صلة',
        'Done': 'تم',
        'Close': 'إغلاق',
        'Your interest in': 'تم تسجيل اهتمامك بفعالية',
        'has been recorded for this demo.': 'لهذا العرض التجريبي.',

        'About': 'نبذة',
        'Purpose and Vision': 'الهدف والرؤية',
        'Virtual University Events Directory helps students, staff, partners, and visitors find university events without searching across many separate channels.': 'يساعد دليل فعاليات الجامعة الافتراضية الطلاب والموظفين والشركاء والزوار على العثور على فعاليات الجامعة دون البحث في قنوات متعددة.',
        'Our vision is to make campus life easier to access by giving every event a clear home with dates, locations, categories, descriptions, and quick actions for sharing or calendar planning.': 'رؤيتنا هي تسهيل الوصول إلى الحياة الجامعية من خلال منح كل فعالية صفحة واضحة تتضمن التاريخ والمكان والتصنيف والوصف وخيارات المشاركة والتقويم.',
        'Team': 'الفريق',
        'Class:': 'الشعبة:',
        'ID:': 'الرقم الجامعي:',
        'Frontend Developer': 'مطوّر الواجهة الأمامية',
        'Database Designer': 'مصمم قاعدة البيانات',
        'UI Designer': 'مصمم واجهة المستخدم',
        'Admin Panel Developer': 'مطوّر لوحة التحكم',
        'JavaScript Developer': 'مطوّر جافاسكربت',
        'Testing and Documentation': 'الاختبار والتوثيق',
        'Frontend development task': 'مهمة تطوير الواجهة الأمامية',
        'Database design task': 'مهمة تصميم قاعدة البيانات',
        'Interface design task': 'مهمة تصميم الواجهة',
        'Admin panel task': 'مهمة لوحة التحكم',
        'JavaScript validation task': 'مهمة التحقق بجافاسكربت',
        'Testing and documentation task': 'مهمة الاختبار والتوثيق',
        'Virtual university campus': 'الحرم الجامعي الافتراضي',
        'Event Submission Policies': 'سياسات تقديم الفعاليات',
        'Submitted events must include a clear title, full description, category, date, location, and suitable image. The admin team reviews each listing before publication and may edit unclear or incomplete details.': 'يجب أن تتضمن الفعاليات المقدمة عنوانا واضحا ووصفا كاملا وتصنيفا وتاريخا ومكانا وصورة مناسبة. يراجع فريق الإدارة كل إدراج قبل النشر وقد يعدل التفاصيل غير الواضحة أو غير المكتملة.',

        'Contact': 'اتصال',
        'Send questions about event listings, partnerships, or administrator access.': 'أرسل أسئلتك حول إدراج الفعاليات أو الشراكات أو صلاحيات المدير.',
        'Your Name': 'اسمك',
        'Email Address': 'البريد الإلكتروني',
        'Message': 'الرسالة',
        'Send Message': 'إرسال الرسالة',
        'Please complete all fields before sending your message.': 'يرجى إكمال جميع الحقول قبل إرسال الرسالة.',
        'Please enter a valid email address.': 'يرجى إدخال بريد إلكتروني صحيح.',
        'Your message was validated successfully. Thank you for contacting us.': 'تم التحقق من رسالتك بنجاح. شكرا لتواصلك معنا.',

        'Explore': 'استكشف',
        'Footer navigation': 'تنقل التذييل',
        'A central place for university events, announcements, and student activities.': 'مكان مركزي لفعاليات الجامعة وإعلاناتها وأنشطة الطلاب.',
        'Virtual Student Services Office': 'مكتب خدمات الطلاب الافتراضي',
        'Built for BWP501.': 'تم إنجازه لمقرر BWP501.',
        'Facebook': 'فيسبوك',
        'Instagram': 'إنستغرام',
        'Twitter': 'تويتر',
        'WhatsApp': 'واتساب',

        'Admin Login | VU Events': 'تسجيل دخول المدير | فعاليات الجامعة',
        'Dashboard | VU Events Admin': 'لوحة التحكم | إدارة فعاليات الجامعة',
        'Add Event | VU Events Admin': 'إضافة فعالية | إدارة فعاليات الجامعة',
        'Edit Event | VU Events Admin': 'تعديل فعالية | إدارة فعاليات الجامعة',
        'Delete Event | VU Events Admin': 'حذف فعالية | إدارة فعاليات الجامعة',
        'Admin Panel': 'لوحة التحكم',
        'View Site': 'عرض الموقع',
        'Logout': 'تسجيل الخروج',
        'Manage': 'إدارة',
        'No.': 'الرقم',
        'Title': 'العنوان',
        'Location': 'المكان',
        'Image': 'الصورة',
        'Actions': 'الإجراءات',
        'No events found.': 'لا توجد فعاليات.',
        'Add Event': 'إضافة فعالية',
        'Edit Event': 'تعديل فعالية',
        'Delete Event': 'حذف فعالية',
        'Add Image from Desktop': 'إضافة صورة من سطح المكتب',
        'Select a JPG, PNG, GIF, or WebP file from your computer.': 'اختر ملف JPG أو PNG أو GIF أو WebP من جهازك.',
        'Description': 'الوصف',
        'Save Event': 'حفظ الفعالية',
        'Update Event': 'تحديث الفعالية',
        'Delete': 'حذف',
        'Cancel': 'إلغاء',
        'Event not found.': 'الفعالية غير موجودة.',
        'Are you sure you want to delete': 'هل أنت متأكد أنك تريد حذف',
        'Image File': 'ملف الصورة',
        'Use username admin and password admin after importing database.sql.': 'استخدم اسم المستخدم admin وكلمة المرور admin بعد استيراد database.sql.',
        'Back to site': 'العودة إلى الموقع',
        'Password': 'كلمة المرور',
        'Username': 'اسم المستخدم',

        'Global Culture Night': 'ليلة الثقافة العالمية',
        'Virtual Sports Challenge': 'تحدي الرياضة الافتراضي',
        'Music Open Stage': 'منصة الموسيقى المفتوحة',
        'Family Learning Day': 'يوم التعلم العائلي',
        'Student Life Stream': 'بث الحياة الطلابية',
        'Online Sports Hall': 'قاعة الرياضة الإلكترونية',
        'Arts Stream Room': 'غرفة بث الفنون',
        'Virtual Auditorium': 'القاعة الافتراضية',
        'An online celebration of student culture with performances, short films, language tables, and interactive showcases from university clubs.': 'احتفال إلكتروني بالثقافة الطلابية يتضمن عروضا وأفلاما قصيرة وطاولات لغات ومعارض تفاعلية من أندية الجامعة.',
        'A student fitness and esports program with friendly competitions, wellness sessions, and live results shared through the university stream.': 'برنامج للياقة والرياضات الإلكترونية للطلاب يتضمن منافسات ودية وجلسات صحية ونتائج مباشرة عبر بث الجامعة.',
        'A live virtual music evening where students perform short sets, vote for favorite acts, and meet the university arts community.': 'أمسية موسيقية افتراضية مباشرة يقدم فيها الطلاب فقرات قصيرة ويصوتون للعروض المفضلة ويتعرفون إلى مجتمع الفنون الجامعي.',
        'A family-friendly online event with workshops, student success stories, and interactive sessions for learners and their supporters.': 'فعالية إلكترونية مناسبة للعائلة تتضمن ورشا وقصص نجاح طلابية وجلسات تفاعلية للمتعلمين وداعميهم.',
    },
};

function t(text) {
    const lang = document.documentElement.lang === 'ar' ? 'ar' : 'en';
    return translateText(text, lang);
}

function translateText(text, lang) {
    if (lang !== 'ar') {
        return text;
    }

    const exact = translations.ar[text];
    if (exact) {
        return exact;
    }

    let translated = translateGeneratedText(text);
    translated = translateDates(translated);
    return translated;
}

function applyLanguage(lang) {
    const isArabic = lang === 'ar';
    document.documentElement.lang = isArabic ? 'ar' : 'en';
    document.documentElement.dir = isArabic ? 'rtl' : 'ltr';

    if (!originalTitle) {
        originalTitle = document.title;
    }
    document.title = isArabic ? translateText(originalTitle, 'ar') : originalTitle;

    const langToggle = document.querySelector('[data-lang-toggle]');
    if (langToggle) {
        langToggle.textContent = isArabic ? 'English' : 'Arabic';
    }

    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const key = element.getAttribute('data-i18n');
        if (!element.dataset.i18nEn) {
            element.dataset.i18nEn = element.textContent.trim();
        }
        element.textContent = isArabic && translations.ar[key] ? translations.ar[key] : element.dataset.i18nEn;
    });

    translateTextNodes(isArabic);
    translateAttributes(isArabic);
}

function translateTextNodes(isArabic) {
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode(node) {
            const parent = node.parentElement;
            if (!parent || parent.closest('script, style, [data-i18n]')) {
                return NodeFilter.FILTER_REJECT;
            }
            return node.textContent.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
        },
    });

    const nodes = [];
    while (walker.nextNode()) {
        nodes.push(walker.currentNode);
    }

    nodes.forEach((node) => {
        if (!originalTextNodes.has(node)) {
            originalTextNodes.set(node, node.textContent);
        }

        const original = originalTextNodes.get(node);
        const trimmed = original.trim();
        if (!trimmed) {
            node.textContent = original;
            return;
        }

        const translated = translateText(trimmed, isArabic ? 'ar' : 'en');
        node.textContent = isArabic ? original.replace(trimmed, translated) : original;
    });
}

function translateAttributes(isArabic) {
    const attributes = ['placeholder', 'title', 'aria-label', 'alt'];
    document.querySelectorAll('[placeholder], [title], [aria-label], [alt]').forEach((element) => {
        attributes.forEach((attribute) => {
            if (!element.hasAttribute(attribute)) {
                return;
            }

            if (!originalAttributes.has(element)) {
                originalAttributes.set(element, {});
            }

            const originals = originalAttributes.get(element);
            if (!originals[attribute]) {
                originals[attribute] = element.getAttribute(attribute);
            }

            const original = originals[attribute];
            element.setAttribute(attribute, isArabic ? translateText(original, 'ar') : original);
        });
    });
}

function translateGeneratedText(text) {
    const pipeMatch = text.match(/^(.+)\s\|\s(.+)$/);
    if (pipeMatch) {
        return `${translateText(pipeMatch[1], 'ar')} | ${translateDates(pipeMatch[2])}`;
    }

    const interestMatch = text.match(/^Your interest in (.+) has been recorded for this demo\.$/);
    if (interestMatch) {
        return `تم تسجيل اهتمامك بفعالية ${translateText(interestMatch[1], 'ar')} لهذا العرض التجريبي.`;
    }

    const previewMatch = text.match(/^(.+) event preview$/);
    if (previewMatch) {
        return `معاينة فعالية ${translateText(previewMatch[1], 'ar')}`;
    }

    const descriptions = [
        [
            'An online celebration of student culture with performances, short films, language tables, and interactive showcases from university clubs.',
            'احتفال إلكتروني بالثقافة الطلابية يتضمن عروضا وأفلاما قصيرة وطاولات لغات ومعارض تفاعلية من أندية الجامعة.',
        ],
        [
            'A student fitness and esports program with friendly competitions, wellness sessions, and live results shared through the university stream.',
            'برنامج للياقة والرياضات الإلكترونية للطلاب يتضمن منافسات ودية وجلسات صحية ونتائج مباشرة عبر بث الجامعة.',
        ],
        [
            'A live virtual music evening where students perform short sets, vote for favorite acts, and meet the university arts community.',
            'أمسية موسيقية افتراضية مباشرة يقدم فيها الطلاب فقرات قصيرة ويصوتون للعروض المفضلة ويتعرفون إلى مجتمع الفنون الجامعي.',
        ],
        [
            'A family-friendly online event with workshops, student success stories, and interactive sessions for learners and their supporters.',
            'فعالية إلكترونية مناسبة للعائلة تتضمن ورشا وقصص نجاح طلابية وجلسات تفاعلية للمتعلمين وداعميهم.',
        ],
    ];

    for (const [english, arabic] of descriptions) {
        if (text.startsWith(english.slice(0, 30))) {
            return text.endsWith('...') ? `${arabic}...` : arabic;
        }
    }

    return text
        .replace(/\bStudent Name ([1-6])\b/g, 'اسم الطالب $1')
        .replace(/\bID:\s*(\d+)/g, 'الرقم الجامعي: $1')
        .replace(/\bClass:\s*(C\d+)/g, 'الشعبة: $1')
        .replace(/©\s*(\d{4})\s*Virtual University Events Directory\./g, '© $1 دليل فعاليات الجامعة الافتراضية.');
}

function translateDates(text) {
    const months = {
        January: 'يناير',
        February: 'فبراير',
        March: 'مارس',
        April: 'أبريل',
        May: 'مايو',
        June: 'يونيو',
        July: 'يوليو',
        August: 'أغسطس',
        September: 'سبتمبر',
        October: 'أكتوبر',
        November: 'نوفمبر',
        December: 'ديسمبر',
    };

    return text.replace(/\b(January|February|March|April|May|June|July|August|September|October|November|December)\s+(\d{1,2}),\s+(\d{4})\b/g, (_, month, day, year) => {
        return `${day} ${months[month]} ${year}`;
    });
}
