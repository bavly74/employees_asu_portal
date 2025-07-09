<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>بوابة خريجي جامعة عين شمس</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; direction:rtl">
السيد/السيدة {{$data->user->name}}، <br>

تحية طيبة وبعد،

@if($data->approved == 1)
        <p>يسرّنا إبلاغكم بأنه قد تم قبول طلب التسجيل الخاص بكم في بوابة خريجي جامعة عين شمس بنجاح.</p>
        <p>يمكنكم الآن الدخول إلى البوابة والاستفادة من جميع الخدمات المتاحة للخريجين عبر الرابط التالي:</p>
        <p><a href="https://alumni.asu.edu.eg/student/login">https://alumni.asu.edu.eg/student/login</a></p>
@elseif($data->approved == 2 && isset($data->rejection_message))
        <p>نود إعلامكم بأنه تم الاعتذار عن قبول طلب التسجيل الخاص بكم، وذلك للأسباب التالية:</p>
        <p>{{$data->rejection_message}}</p>
        <p>نرجو منكم مراجعة البيانات والمستندات، وإعادة إرسال الطلب بعد استيفاء الشروط المطلوبة.
        يمكنكم التسجيل من خلال الرابط التالي</p>
        <p><a href="https://alumni.asu.edu.eg/student/register">https://alumni.asu.edu.eg/student/register</a></p>

@endif

تحياتنا،
فريق بوابة خريجي جامعة عين شمس
<img src="{{ asset('/storage/' . app('settings')->logo) }}" style="margin: auto;display:block;width:150px">

</body>
</html>
