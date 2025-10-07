<?php
require_once __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

try {
        // Configure font
$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

    // Create an instance of mPDF
    $mpdf = new Mpdf(['mode'=>'utf-8','format'=>'A4','default_font'=>'dejavusans','orientation'=>'P',
    'margin_left'=>15,'margin_right'=>15,
    'margin_top'=>70,'margin_bottom'=>40,
    'margin_header'=>0,'margin_footer'=>0

]);


    $mpdf->SetDirectionality('rtl');
    $mpdf->autoArabic=true;

$mpdf->SetHTMLHeader('
<table width="100%" style="border-collapse: collapse;font-family:amiri;border-spacing:0;margin:0;padding:0;">
    <tr style="">
        <td width="33%" style="border:none;
                    font-size: larger;
                    line-height:2;
                    text-align:center;
                    font-weight: bold;">
            <div>دولــة ليبيــــــا</div>
                <div style="color:#f31504;">المجلس الصحـــــــي العــــام</div>
            </div>
                
        </td>
        <td rowspan="2" width="33%" style="border:none; padding:10px; text-align:center;">
            <div class="col-md-4">
                <img src="./Capture.png" style="width:150px;heigth:100px;" id="logo">
            </div>
        </td>
        <td width="33%" style="border:none; padding:10px; text-align:center;line-height:2;">
            <div class="col-md-4">
                <div class="title" style="justify-items: center;
                    font-size: larger;
                    font-weight: bold;">
                        <div class="header" style="padding-bottom:5px;">State of libya</div>
                        <div class="sub_header" style="color:#f31504;padding-bottom:5px;">General Health Council</div>
                        <div class="sub_header" style="color:#f31504;padding-bottom:5px;">G.H.C</div>
                </div>

            </div>
        </td>
        
    </tr>
<tr style="border-spacing:0;">
<td style="margin-bottom: -30px;padding-bottom:-30px;font-family:amiri"><p>الإشاري/....................</p></td>
    <td>
        <div style="margin-bottom: -30px;padding-bottom:-30px;">
            <p style="font-family:amiri">التاريخ ...../..../.........14 هـ</p>
            <p>الموافق ...../..../........20 م</p>
        </div>
    </td>
</tr>
</table>
<div style="border-top: 1px solid #000; margin-bottom:100px 0;" ></div>
');

//   Add Footer

$mpdf->SetHTMLFooter('
<div style="border-top: 1px solid #000;"></div>

<table width="100%" style="border-collapse: collapse;border-spacing:0;margin:0;padding:0;">
    <tr style="">

                <td width="33%" style="border:none;
                    line-height:1.5;
                    text-align:center;
                    ">
                        <p><img src="./address.png" style="width:20px;height:20px;vertical-align:middle;" /><lable>طرابلس السبعة-بالقرب من جهاز الإسعاف و الطوارئ</lable></p>
                        
                        <p><lable>INFO@GHC.GOV.LY</lable><img src="./web.png" style="width:20px;height:20px;vertical-align:middle;" /></p>

                
                </td>
               <td width="33%" style="border:none;
                    line-height:1.5;
                    text-align:center;
                ">
                <i class="mdi mdi-home"></i>
                    <p><lable dir="rtl">47 47 091-552</lable><img src="./tel.png" style="width:15px;height:15px;vertical-align:middle;" /></p>
                    <p>48 48 091-552 <img src="./tel.png" style="width:15px;height:15px;vertical-align:middle;" /></p>
                    <p>49 49 091-552 <img src="./tel.png" style="width:15px;height:15px;vertical-align:middle;" /></p>
                
                </td>
        </tr>
        </table>

        ');


    // Add content to the PDF
    $html = '<h1 dir="rtl" style="text-align:center">السيد/ مدير مكتب الشؤون الإدارية والمالية</h1>

<p dir="rtl">&nbsp;</p>

<p dir="rtl"><strong><em><span style="font-size:18px">تحية طيبة وبعد ...</span></em></strong></p>

<p dir="rtl">&nbsp;</p>

<p dir="rtl"><span style="font-size:18px">أنا مقدمة الطلب <strong>مريم عبد الرحمن الماقوري </strong>موظفة في تقنية المعلومات والدعم الفني نظرا للظروف الحالية من صعوبة في المواصلات و قلة الإمكانيات المتاحة في القسم ورغبتي في تطوير المهارات فيما يخص التخصص أتقدم بطلب الإنتقالة من الجهه الحالية راجية منكم تفهم موقفي والموافقة علي طلبي وتسهيل الأمور .</span></p>

<p dir="rtl">&nbsp;</p>
<p dir="rtl" style="text-align:left"><span style="font-size:18px"><strong>تقبلوا مني فائق الشكر والتقدير ....</strong></span></p>
                

    
    ';
    $mpdf->SetWatermarkImage('./Capture.png',0.1,[150,150]);
    $mpdf->showWatermarkImage=true;
    $mpdf->WriteHTML($html);

    // Output the PDF to the browser
    $mpdf->Output('example.pdf', \Mpdf\Output\Destination::INLINE);
} catch (\Mpdf\MpdfException $e) {
    // Handle exceptions
    echo $e->getMessage();
}
