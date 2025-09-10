<table border="2">
    <thead>
        <tr>
            <th colspan="10" align="center"><b>Informed Consent Data</b></th>
        </tr>
    </thead>
</table>
<table style="background-color:red">
    <thead>
        <tr>
            <th> أسم الباحث الرئيسي ( رباعي ) باللغة العربية </th>
            <th>أسم الباحث الرئيسي ( رباعي ) باللغة الإنجليزية </th>
            <th> الرقم القومي للباحث الرئيسي </th>
            <th> جهة العمل </th>
            <th> الأيميل الرسمي التي سيتم عليه التواصل </th>
            <th> رقم التليفون </th>
            <th> رقم الواتس أب </th>
            <th> الدرجة العلمية الحاصل عليها الباحث </th>
            <th> القسم الأكاديمي التابع له </th>
            <th> التخصص الأكاديمي </th>
            <th> سنة القيد </th>
            <th> نوع البحث : </th>
            <th> المعدل التراكمي (GPA) للباحث المقيد بالدراسات العليا </th>
            <th> أسم البحث باللغة العربية : </th>
            <th> أسم البحث باللغة الإنجليزية : </th>
            <th> أسم المشرف الرئيسي </th>
            <th> المؤسسة التابع لها المشرف الرئيسي </th>
            <th> أسم المشرف المساعد</th>
            <th> المؤسسة التابع لها المشرف المساعد </th>
            <th> رقم الموافقة المستنيرة: </th>

            <th> نوع الدراسة: </th>
            <th> تاريخ بداية الدراسة: </th>
            <th> تاريخ نهاية الدراسة: </th>
            <th> النشر: </th>

        </tr>
    </thead>
    <tbody>
        @foreach ($data as $row)
            <tr>
                <td>{{ $row->fullNameAr }}</td>
                <td>{{ $row->fullNameEn }}</td>
                <td>{{ $row->notionalId }}</td>
                <td>{{ $row->workStation }}</td>
                <td>{{ $row->email }}</td>
                <td>{{ $row->phone }}</td>
                <td>{{ $row->whatsAppNumber }}</td>
                <td>{{ $row->educationdegree }}</td>
                <td>{{ $row->mejor }}</td>
                <td>{{ $row->mejor2 }}</td>
                <td>{{ $row->joinDate }}</td>
                <td>{{ $row->reashrchType }}</td>
                <td>{{ $row->GPA }}</td>
                <td>{{ $row->reasarchNameAr }}</td>
                <td>{{ $row->reasarchNameEn }}</td>
                <td>{{ $row->superNameAr }}</td>
                <td>{{ $row->orgSuperName }}</td>
                <td>{{ $row->superAssestNameEn }}</td>
                <td>{{ $row->orgnizationName }}</td>
                <td>{{ $row->numberOfApprove }}</td>
                <td>{{$row->education_type}}</td>
                <td>{{$row->education_start_date}}</td>
                <td>{{$row->education_end_date}}</td>
                @if(isset($row->published))
                <td>{{$row->published==1 ? 'نعم' : لا}}</td>
                @endif

            </tr>
        @endforeach
    </tbody>
</table>
