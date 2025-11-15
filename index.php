<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام تقييم خدمات الجامعة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>نظام تقييم خدمات الجامعة</h1>
</header>

<section class="container">
    <form action="save.php" method="POST" id="feedbackForm">
        <label>الاسم:</label>
        <input type="text" name="name" required>

        <label>القسم:</label>
        <input type="text" name="department" required>

        <label>نوع الخدمة:</label>
        <select name="service" required>
            <option value="">اختر الخدمة</option>
            <option>الدعم الأكاديمي</option>
            <option>الخدمات الإلكترونية</option>
            <option>المكتبة</option>
            <option>شؤون الطلاب</option>
        </select>

        <label>التقييم:</label>
        <select name="rating" required>
            <option value="">اختر التقييم</option>
            <option>ممتاز</option>
            <option>جيد جدًا</option>
            <option>جيد</option>
            <option>متوسط</option>
            <option>ضعيف</option>
        </select>

        <label>ملاحظات:</label>
        <textarea name="notes"></textarea>

        <button type="submit">إرسال التقييم</button>
    </form>
</section>

</body>
</html>
