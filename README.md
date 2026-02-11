# XCell - WooCommerce Theme 🛒

תימת WordPress מותאמת אישית לאתר המסחר האלקטרוני של XCell (AllPhone).

## 📋 תיאור

תימה מותאמת אישית עם אינטגרציה מלאה ל-WooCommerce, תמיכה ב-RTL (עברית), ופונקציונליות מתקדמת למכירת מוצרי סלולר ואלקטרוניקה.

## ✨ תכונות עיקריות

- **אינטגרציה מלאה עם WooCommerce** - תבניות מותאמות אישית לכל עמודי החנות
- **תמיכה מלאה ב-RTL** - עיצוב מותאם לעברית
- **Custom Fields** - שדות מותאמים אישית למוצרים ועמודים
- **Phone Series Taxonomy** - טקסונומיה מיוחדת לסדרות מכשירי סלולר
- **Widgets מותאמים אישית:**
  - ProductTags - סינון לפי תגיות מוצר
  - CustomRangePrice - סינון לפי טווח מחירים
- **AJAX Endpoints** - חיפוש מוצרים ועגלת קניות דינמית
- **אופטימיזציות ביצועים** - קוד מותאם לביצועים גבוהים

## 📁 מבנה הפרויקט

```
xcell.co.il/
├── assets/              # CSS, JS, תמונות וספריות חיצוניות
├── systems/             # מערכות מותאמות אישית
│   ├── CustomFields/    # שדות מותאמים אישית
│   ├── CustomTaxonomy/  # טקסונומיות מותאמות
│   ├── ExtraProductAddons/  # תוספות למוצרים
│   └── PhoneSeries.php  # מערכת סדרות מכשירים
├── widgets/             # Widgets מותאמים אישית
├── woocommerce/         # תבניות WooCommerce מותאמות
├── template-parts/      # חלקי תבניות
├── functions.php        # פונקציות התימה הראשיות
├── header.php           # Header
├── footer.php           # Footer
├── home.php             # עמוד הבית
└── PERFORMANCE_OPTIMIZATION_REPORT.md  # דוח אופטימיזציה

```

## 🚀 התקנה

1. העתק את התיקייה לתיקיית `wp-content/themes/`
2. הפעל את התימה דרך לוח הבקרה של WordPress
3. ודא ש-WooCommerce מותקן ופעיל
4. הגדר את התפריטים: PrimaryMenu ו-SubMenu

## ⚙️ דרישות מערכת

- WordPress 5.8+
- WooCommerce 5.0+
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+

## 📊 דוח אופטימיזציה

הפרויקט כולל דוח מקיף לאופטימיזציה של ביצועים:
👉 **[PERFORMANCE_OPTIMIZATION_REPORT.md](./PERFORMANCE_OPTIMIZATION_REPORT.md)**

הדוח כולל:
- ✅ 20 המלצות מפורטות עם קוד מוכן
- ✅ זיהוי בעיות N+1 queries
- ✅ המלצות לאינדקסים ב-DB
- ✅ אסטרטגיות Caching
- ✅ תוכנית יישום ל-4 שבועות

### בעיות קריטיות שזוהו:
1. N+1 Query Problems בפונקציות חיפוש ועגלה
2. חוסר מנגנוני Caching (transients/object cache)
3. חוסר אינדקסים על meta_keys קריטיים
4. שאילתות כבדות בלולאות

### שיפור צפוי:
- ⚡ 70-80% הפחתה בזמן טעינה
- 📉 85-90% הפחתה במספר שאילתות DB
- 🔋 60% הפחתה בעומס CPU

## 🔧 תצורה

### הגדרות מומלצות ב-wp-config.php:
```php
define('WP_CACHE', true);
define('WP_POST_REVISIONS', 3);
define('AUTOSAVE_INTERVAL', 300);
```

### אינדקסים מומלצים ל-MariaDB:
```sql
ALTER TABLE wp_postmeta ADD INDEX idx_meta_stock_status (meta_key(20), meta_value(20));
ALTER TABLE wp_postmeta ADD INDEX idx_meta_price (meta_key(20), meta_value(20));
ALTER TABLE wp_postmeta ADD INDEX idx_meta_global_unique_id (meta_key(50), meta_value(50));
```

## 🛠️ פיתוח

### Git Workflow:
```bash
# יצירת branch חדש לפיצ'ר
git checkout -b feature/feature-name

# Commit שינויים
git add .
git commit -m "תיאור השינוי"

# Push ל-GitHub
git push origin feature/feature-name
```

### מבנה Commits:
```
feat: תכונה חדשה
fix: תיקון באג
perf: שיפור ביצועים
refactor: שיפור קוד
docs: עדכון תיעוד
style: שינויי עיצוב
```

## 📝 Custom Fields

### HomePage:
- `top_categories` - קטגוריות מובילות
- `brands_categories` - מותגים מובילים

### ContactUs:
- `contact_details` - פרטי יצירת קשר

### FAQ:
- `faq_items` - שאלות ותשובות

## 🎨 Customization

### צבעים ראשיים (CSS Variables):
```css
--color-1: #163040;  /* צבע ראשי */
--color-2: #f8f8f8;  /* רקע */
--color-3: #ff6b6b;  /* הדגשה */
--border-color: #e0e0e0;
```

### Hooks זמינים:
- `woocommerce_before_shop_loop`
- `woocommerce_after_shop_loop`
- Custom AJAX actions

## 🔐 אבטחה

- ✅ Nonce verification בכל AJAX requests
- ✅ Sanitization של כל ה-inputs
- ✅ Escaping של כל ה-outputs
- ✅ חסימת גישה ישירה לקבצים

## 📞 תמיכה

לשאלות או בעיות, פתח Issue ב-GitHub או צור קשר עם צוות הפיתוח.

## 📜 רישיון

קוד קנייני - AllPhone / XCell

---

**גרסה נוכחית:** 1.0.0 (Baseline)  
**עדכון אחרון:** פברואר 2026  
**מפתחים:** צוות AllPhone

🚀 **הבא בתור:** יישום אופטימיזציות ביצועים לפי הדוח המקיף
