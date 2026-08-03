
@php
    $property= App\Models\Property::find($contract->property_id);
    $applicant= App\Models\User::find($contract->tenant_id);
    $pfs = App\Models\PropertyFeature::all();
@endphp
<html>

<head>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252">
<meta name=Generator content="Microsoft Word 15 (filtered)">
<title>Agreement of Lease</title>
<style>
<!--
 /* Font Definitions */
 @font-face
	{font-family:Wingdings;
	panose-1:5 0 0 0 0 0 0 0 0 0;}
@font-face
	{font-family:"Cambria Math";
	panose-1:2 4 5 3 5 4 6 3 2 4;}
@font-face
	{font-family:Calibri;
	panose-1:2 15 5 2 2 2 4 3 2 4;}
@font-face
	{font-family:Verdana;
	panose-1:2 11 6 4 3 5 4 4 2 4;}
@font-face
	{font-family:"Arial Unicode MS";
	panose-1:2 11 6 4 2 2 2 2 2 4;}
@font-face
	{font-family:Cambria;
	panose-1:2 4 5 3 5 4 6 3 2 4;}
@font-face
	{font-family:"Barclays Sans";}
@font-face
	{font-family:"Expert Sans Regular";}
@font-face
	{font-family:Tahoma;
	panose-1:2 11 6 4 3 5 4 4 2 4;}
 /* Style Definitions */
 p.MsoNormal, li.MsoNormal, div.MsoNormal
	{margin:0in;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;}
h1
	{mso-style-name:"Heading 1\,Agt Head 1\,MisHead1\,Normalhead1\,Heading 1 Char\,Agt Head 1 Char\,MisHead1 Char\,Normalhead1 Char\,Heading\,2\,Heading Char\,2 Char\,rp_Heading 1 Char\,rp_Heading 1\,h1\,A MAJOR\/BOLD\,Schedheading\,Heading 1\(Report Only\)\,h1 chapter heading\,Section Heading";
	mso-style-link:"Heading 1 Char1\,Agt Head 1 Char1\,MisHead1 Char1\,Normalhead1 Char1\,Heading 1 Char Char\,Agt Head 1 Char Char\,MisHead1 Char Char\,Normalhead1 Char Char\,Heading Char1\,2 Char1\,Heading Char Char\,2 Char Char\,rp_Heading 1 Char Char\,rp_Heading 1 Char1\,h1 Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.3in;
	text-indent:-.3in;
	page-break-after:avoid;
	font-size:16.0pt;
	font-family:"Cambria",serif;}
h2
	{mso-style-name:"Heading 2\,Agt Head 2\,MisHead2\,Normalhead2\,Heading 2 Char\,Agt Head 2 Char\,MisHead2 Char\,Normalhead2 Char\,V_Head2 Char\,rp_Heading 2 Char\,V_Head2\,rp_Heading 2\,Section\,m\,Body Text \(Reset numbering\)\,Reset numbering\,H2\,h2\,TF-Overskrit 2\,h2 main heading\,2m\,h";
	mso-style-link:"Heading 2 Char1\,Agt Head 2 Char1\,MisHead2 Char1\,Normalhead2 Char1\,Heading 2 Char Char\,Agt Head 2 Char Char\,MisHead2 Char Char\,Normalhead2 Char Char\,V_Head2 Char Char\,rp_Heading 2 Char Char\,V_Head2 Char1\,rp_Heading 2 Char1\,Section Char\,m Char\,H2 Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.4in;
	text-indent:-.4in;
	line-height:150%;
	page-break-after:avoid;
	font-size:14.0pt;
	font-family:"Cambria",serif;
	font-style:italic;}
h3
	{mso-style-name:"Heading 3\,Agt Head 3\,MisHead3\,Normalhead3\,Heading 3 Char\,Agt Head 3 Char\,MisHead3 Char\,Normalhead3 Char\,rp_Heading 3 Char\,rp_Heading 3";
	mso-style-link:"Heading 3 Char1\,Agt Head 3 Char1\,MisHead3 Char1\,Normalhead3 Char1\,Heading 3 Char Char\,Agt Head 3 Char Char\,MisHead3 Char Char\,Normalhead3 Char Char\,rp_Heading 3 Char Char\,rp_Heading 3 Char1";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.5in;
	text-align:center;
	text-indent:-.5in;
	page-break-after:avoid;
	font-size:13.0pt;
	font-family:"Cambria",serif;}
h4
	{mso-style-name:"Heading 4\,Agt Head 4\,Normalhead4\,MisHead4\,rp_Heading 4";
	mso-style-link:"Heading 4 Char\,Agt Head 4 Char\,Normalhead4 Char\,MisHead4 Char\,rp_Heading 4 Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.6in;
	text-indent:-.6in;
	line-height:150%;
	page-break-after:avoid;
	font-size:11.0pt;
	font-family:"Arial",sans-serif;
	font-weight:normal;
	font-style:italic;}
h5
	{mso-style-name:"Heading 5\,Heading 5\(unused\)\,Level 3 - \(i\)\,Appendix A to X\,Appendix A to X1\,Appendix A to X2\,Appendix A to X11\,Heading 5   Appendix A to X\,Heading 5   Appendix A to X1\,Heading 5   Appendix A to X2\,Heading 5   Appendix A to X11\,h5\,secx n\.n\.n\.n\,H51\,H52\,H5";
	mso-style-link:"Heading 5 Char1\,Heading 5\(unused\) Char1\,Level 3 - \(i\) Char1\,Appendix A to X Char1\,Appendix A to X1 Char1\,Appendix A to X2 Char1\,Appendix A to X11 Char1\,Heading 5   Appendix A to X Char1\,Heading 5   Appendix A to X1 Char1\,h5 Char1\,secx n\.n\.n\.n Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.7in;
	text-align:center;
	text-indent:-.7in;
	page-break-after:avoid;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;}
h6
	{mso-style-name:"Heading 6\,Heading 6\(unused\)\,Legal Level 1\.\,L1 PIP\,Heading 6  Appendix Y & Z";
	mso-style-link:"Heading 6 Char\,Heading 6\(unused\) Char\,Legal Level 1\. Char\,L1 PIP Char\,Heading 6  Appendix Y & Z Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.8in;
	text-indent:-.8in;
	page-break-after:avoid;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;
	font-style:italic;}
p.MsoHeading7, li.MsoHeading7, div.MsoHeading7
	{mso-style-name:"Heading 7\,Heading 7\(unused\)\,Legal Level 1\.1\.\,L2 PIP";
	mso-style-link:"Heading 7 Char\,Heading 7\(unused\) Char\,Legal Level 1\.1\. Char\,L2 PIP Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.9in;
	text-align:justify;
	text-indent:-.9in;
	page-break-after:avoid;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;
	font-weight:bold;}
p.MsoHeading8, li.MsoHeading8, div.MsoHeading8
	{mso-style-link:"Heading 8 Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:1.0in;
	text-indent:-1.0in;
	page-break-after:avoid;
	border:none;
	padding:0in;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;
	color:blue;
	font-style:italic;}
p.MsoHeading9, li.MsoHeading9, div.MsoHeading9
	{mso-style-name:"Heading 9\,Heading 9 \(defunct\)";
	mso-style-link:"Heading 9 Char\,Heading 9 \(defunct\) Char";
	margin-top:12.0pt;
	margin-right:0in;
	margin-bottom:3.0pt;
	margin-left:1.1in;
	text-align:justify;
	text-indent:-1.1in;
	font-size:11.0pt;
	font-family:"Times New Roman",serif;}
p.MsoHeader, li.MsoHeader, div.MsoHeader
	{mso-style-link:"Header Char";
	margin:0in;
	font-size:10.0pt;
	font-family:"Arial",sans-serif;}
p.MsoFooter, li.MsoFooter, div.MsoFooter
	{mso-style-link:"Footer Char";
	margin:0in;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;}
span.MsoPageNumber
	{font-family:"Times New Roman",serif;}
p.MsoBodyTextIndent, li.MsoBodyTextIndent, div.MsoBodyTextIndent
	{mso-style-link:"Body Text Indent Char";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.5in;
	line-height:150%;
	font-size:10.0pt;
	font-family:"Arial",sans-serif;}
span.Heading1Char1
	{mso-style-name:"Heading 1 Char1\,Agt Head 1 Char1\,MisHead1 Char1\,Normalhead1 Char1\,Heading 1 Char Char\,Agt Head 1 Char Char\,MisHead1 Char Char\,Normalhead1 Char Char\,Heading Char1\,2 Char1\,Heading Char Char\,2 Char Char\,rp_Heading 1 Char Char\,rp_Heading 1 Char1\,h1 Char";
	mso-style-link:"Heading 1\,Agt Head 1\,MisHead1\,Normalhead1\,Heading 1 Char\,Agt Head 1 Char\,MisHead1 Char\,Normalhead1 Char\,Heading\,2\,Heading Char\,2 Char\,rp_Heading 1 Char\,rp_Heading 1\,h1\,A MAJOR\/BOLD\,Schedheading\,Heading 1\(Report Only\)\,h1 chapter heading\,Section Heading";
	font-family:"Cambria",serif;
	font-weight:bold;}
span.Heading4Char
	{mso-style-name:"Heading 4 Char\,Agt Head 4 Char\,Normalhead4 Char\,MisHead4 Char\,rp_Heading 4 Char";
	mso-style-link:"Heading 4\,Agt Head 4\,Normalhead4\,MisHead4\,rp_Heading 4";
	font-family:"Arial",sans-serif;
	font-style:italic;}
span.BodyTextIndentChar
	{mso-style-name:"Body Text Indent Char";
	mso-style-link:"Body Text Indent";
	font-family:"Arial",sans-serif;}
span.HeaderChar
	{mso-style-name:"Header Char";
	mso-style-link:Header;
	font-family:"Arial",sans-serif;}
span.FooterChar
	{mso-style-name:"Footer Char";
	mso-style-link:Footer;
	font-family:"Arial",sans-serif;}
p.LeaseTitle, li.LeaseTitle, div.LeaseTitle
	{mso-style-name:LeaseTitle;
	margin-top:12.0pt;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:17.85pt;
	text-align:center;
	font-size:18.0pt;
	font-family:"Arial",sans-serif;
	font-weight:bold;}
p.TextNormalCentre, li.TextNormalCentre, div.TextNormalCentre
	{mso-style-name:TextNormalCentre;
	margin-top:0in;
	margin-right:1.95pt;
	margin-bottom:0in;
	margin-left:39.15pt;
	text-align:center;
	line-height:150%;
	font-size:11.0pt;
	font-family:"Barclays Sans";
	font-weight:bold;}
p.LightList-Accent51, li.LightList-Accent51, div.LightList-Accent51
	{mso-style-name:"Light List - Accent 51";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:0in;
	margin-left:.5in;
	font-size:12.0pt;
	font-family:"Arial",sans-serif;}
p.Heading2New, li.Heading2New, div.Heading2New
	{mso-style-name:"Heading 2 \(New\)";
	margin-top:0in;
	margin-right:0in;
	margin-bottom:12.0pt;
	margin-left:0in;
	text-align:justify;
	font-size:10.0pt;
	font-family:"Arial",sans-serif;}
 /* Page Definitions */
 @page WordSection1
	{size:8.5in 11.0in;
	margin:56.9pt 63.0pt 44.95pt 1.0in;
	border:double windowtext 4.5pt;
	padding:1.0pt 4.0pt 1.0pt 4.0pt;}
div.WordSection1
	{page:WordSection1;}
 /* List Definitions */
 ol
	{margin-bottom:0in;}
ul
	{margin-bottom:0in;}
-->
</style>

</head>

<body lang=EN-US link=blue vlink="#954F72" style='word-wrap:break-word'>

<div class=WordSection1>

<p class=MsoNormal>   </p>

<p class=LeaseTitle style='margin-top:0in;line-height:150%'><span lang=EN-ZA
style='font-size:14.0pt;line-height:150%;font-family:"Barclays Sans"'>COMMERCIAL
LEASE AGREEMENT</span></p>

<p class=LeaseTitle style='margin-top:0in;line-height:150%'><span lang=EN-ZA
style='font-size:14.0pt;line-height:150%;font-family:"Barclays Sans"'>&nbsp;</span></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Barclays Sans"'>(Consisting
of the SCHEDULE and General Condition of the lease)</span></p>

<div>

<table cellspacing=0 cellpadding=0 hspace=0 vspace=0 align=left>
 <tr>
  <td valign=top align=left style='padding-top:0in;padding-right:9.0pt;
  padding-bottom:0in;padding-left:9.0pt'>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>made and entered into by and
  between</span></p>
  </td>
 </tr>
</table>

</div>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Barclays Sans"'>&nbsp;</span></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Barclays Sans"'>&nbsp;</span></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Barclays Sans"'>&nbsp;</span></p>

<div>

<table cellspacing=0 cellpadding=0 hspace=0 vspace=0 align=left>
 <tr>
  <td valign=top align=left style='padding-top:0in;padding-right:9.0pt;
  padding-bottom:0in;padding-left:9.0pt'>
  <p class=TextNormalCentre><span lang=EN-ZA>,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>(hereinafter called “the LESSEE”)
  of the first part.</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>and</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>SYSTEMAX LIMITED (Registration
  No. 91535)</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA> (hereinafter called “the LESSOR”)
  of the second part.</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>The LESSOR hereby lets to the
  LESSEE who hereby hires the premises known as Shop no ,,,,,,,  on the ground
  floor of all that development on Plot 119 commonly known as “ PMS
  Mall situated along Mwai Kibaki Road- Mikocheni Dar es Salaam.</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>This lease agreement has been
  entered into this………………… day of………………………………2020</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  </td>
 </tr>
</table>

</div>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Barclays Sans"'>&nbsp;</span></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:9.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>                </span></b><a
name="_Toc337545254"></a></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:9.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:9.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:9.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=Heading2New style='margin-bottom:0in;line-height:150%'><b><span
style='font-size:9.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>
  </span></b></p>

<p class=Heading2New style='margin-bottom:0in;line-height:150%'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><span style='font-size:
10.0pt;font-family:"Expert Sans Regular",sans-serif'>1.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>INTERPRETATION
AND PRELIMINARY</span></h1>

<p class=MsoNormal style='margin-left:.5in;text-align:justify;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Unless
such meaning is inconsistent with the cont</span><span lang=EN-GB
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>e</span><span
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>xt
the following terms shall throughout this agreement have the meanings
respectively ascribed to them, namely: </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“the
SCHEDULE” shall mean the SCHEDULE to this Agreement. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“the
PREMISES” shall mean the PREMISES as demarcated on the plan marked Annexure A.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“the
BUILDING” shall mean the building situated on Plot No.119 Mwai Kibaki Road
Msasani Area Dar es Salaam – Tanzania.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.4<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'> “the
LAND” shall mean the immovable property situated on Plot No.119 Mwai Kibaki
Road Msasani Area Dar es Salaam – Tanzania.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.5<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“the
LESSEE’S PRO RATA PORTION” shall mean the percentage stated in section 5 of the
SCHEDULE and calculated as the proportion which the RENTABLE AREA OF THE
PREMISES bears to the RENTABLE AREA OF THE BUILDING.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.6<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“the
RENTABLE AREA OF THE PREMISES” shall mean the rentable area of the PREMISES
stated in section 5 of the SCHEDULE.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.7<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>“INVITEES’
shall mean the directors, employees, agents, customers, clients, invitees,
contractors, suppliers, consultants, visitors, licensees, tenants and/ or sub-tenants
of the LESSEE or the LESSOR, as the case may be.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>1.8<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'> “ASSOCIATED
PERSON” means in relation to any entity, a person who (by reference to all the
relevant circumstances) performs services for or on behalf of that entity in
any capacity and including, without limitation, employees, agents,
subsidiaries, representatives and subcontractors.</span></p>

<h1 style='margin-left:39.25pt;text-indent:-.25in'><a name="_Toc337545256"><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>2.0<span
style='font:7.0pt "Times New Roman"'>&nbsp; </span></span><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>LEASE</span></a></h1>

<p class=MsoNormal style='margin-left:.25in'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>The Lessor lets the premises to
the Lessee which hires the premises subject to and the terms and conditions set
out in this agreement.</span></p>

<p class=MsoNormal style='margin-left:.25in'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:39.25pt;text-indent:-.25in'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>3.0<span style='font:7.0pt "Times New Roman"'>&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>COMMENCEMENT
AND DURATION OF LEASE</span></h1>

<p class=MsoNormal>&nbsp;</p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in;line-height:150%'><span lang=EN-GB style='font-size:10.0pt;line-height:
150%;font-family:"Expert Sans Regular",sans-serif'>3.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'>This Agreement shall commence on
the commencement date and shall continue for the agreed period until the Expiration
Date of the lease unless the agreement is renewed by both parties in writing.</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in;line-height:150%'><span lang=EN-GB style='font-size:10.0pt;line-height:
150%;font-family:"Expert Sans Regular",sans-serif'>3.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'> This agreement shall be for a
period of<b> …… years </b>unless the same is earlier terminated by either party
prior to its expiry.</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in;line-height:150%'><span lang=EN-GB style='font-size:10.0pt;line-height:
150%;font-family:"Expert Sans Regular",sans-serif'>3.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'>Any occupation by the LESSEE
after the expiration of this lease without the consent of the LESSOR shall be
construed to be a monthly tenancy at the last monthly rent payable in terms hereof,
plus escalation at the rate as applied in the previous lease period and shall
otherwise be on the terms and conditions herein specified, as far as may be
applicable.</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in;line-height:150%'><span lang=EN-GB style='font-size:10.0pt;line-height:
150%;font-family:"Expert Sans Regular",sans-serif'>3.4<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'>The parties agree that the LESSEE
shall ensure that the business commences on the date of commencement as stated
herein and failure to commence business shall be a breach of the terms of this
contract and that the Lessor shall have the right to terminate this agreement.</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in;line-height:150%'><span lang=EN-GB style='font-size:10.0pt;line-height:
150%;font-family:"Expert Sans Regular",sans-serif'>3.5<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'>The parties herein agree that in event
of failure by the LESSEE to commence business on the date stated herein being
the rent commencement date, the LESSOR shall have the right to terminate the
lease subject to a fourteen (14) days notice.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Ref337534565"></a><a
name="_Toc337545257"><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>4.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>RENT
AND OTHER PAYMENTS</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
monthly rent payable in terms of this lease is an amount of <b>USD…..per sqm</b>
exclusive of VAT and that such amount shall be payable in advance for <span
style='color:red'>each quarter period of the lease. The rent shall be paid
subject to the deduction of withholding tax, directly to the bank account of
the Lessor as shall be indicated on the formal invoice to be submitted to the
Lessee.</span></span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
withholding tax chargeable on the rent shall be an amount equivalent to <b>10% </b>of
the total rent payable and for the service charge, the withholding tax shall be
at the rate of <b>5%.</b></span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
rent for the premises shall be chargeable either on the commencement date or
then opening date for the business whichever comes earlier.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.4<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
Lessee shall ensure that prior to being handed over the shop and commencement
of the fit-out period, to pay a security deposit equivalent to<b> 3 months</b>
rent and service charge. That for purposes of clarity, the amount to be paid
shall be <b>USD…………………………</b> as the security deposit for the period of the
lease. This amount shall be refundable at the expiry of the lease after the
deduction of all expenses for repairs and renovation of the leased premises
except for the usual normal wear and tear.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.5<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>That
in addition to the rent payment, the Lessee shall be required to pay for the
Electricity charges for lighting in advance alongside the rent for the leased
premises. The Air Condition electricity charge shall be payable at the end of
every month after the invoice is provided by the Lessor.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.6<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
parties herein agree that the Unit Price for electricity is <span
style='color:red'>500 TZS inclusive of VAT,</span> maintenance fee, generator
service charge as well as transformer service charge.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span
style='font-family:"Expert Sans Regular",sans-serif'>4.7<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-family:"Expert Sans Regular",sans-serif'>The
lessee will be refunded the security deposit upon the expiry of the lease or if
the same is earlier terminated and the leased premises are found not to have
any need for repairs. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>4.8<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
parties herein agree that there will be an annual rent increase for the leased
premises at a negotiable rate of <b>3% </b>per year from the date of signing
this agreement. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;line-height:150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Ref480704772"></a><a
name="_Toc337545259"><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>COMMON AREAS, OPERATING AND SERVICE CHARGE</span></a></h1>

<p class=MsoNormal style='margin-left:.25in;text-indent:-.25in;line-height:
115%'><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'> For the purposes of this clause 5:</span></p>

<p class=MsoNormal style='margin-left:1.5in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Operating and service costs shall mean the reasonable costs (for
which the lease is not otherwise liable in terms of this agreement) incurred by
the lessor in connection with the management, maintenance, repair and operation
of the common areas including but not limited to, the costs of:</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Cleaning the shopping Centre and the property.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Providing security in respect of the shopping center and the
property.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Maintaining and escalators if any.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.4<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Providing electricity, water and other necessary services to the
common areas.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.5<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Servicing, repairing and maintain the air condition and the air
condition installations.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.6<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Insurance premiums.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.7<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Costs for towel and other toilet services and the cost of
maintaining indoor and outdoor plants.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.8<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Repairs, maintenance contracts and general maintenance of whatever
kind.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.9<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Redecorating and painting.</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.10<span style='font:7.0pt "Times New Roman"'>&nbsp; </span></span><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Servicing, repairing and maintaining the fire extinguishing
equipment and more particularly the sprinkler system</span></p>

<p class=MsoNormal style='margin-left:2.0in;text-indent:-.5in;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.1.1.11<span style='font:7.0pt "Times New Roman"'>&nbsp; </span></span><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:red'>Maintaining the car park.</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in'><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>        The lessee’s contribution shall mean the amount stipulated
in item 16 of the schedule, it being agreed that this amount shall in the first
year of the lease be capped at….% of the rental and shall escalate annually at
a rate of….% of the preceding year’s contribution or the lessee’s pro-rata
share of the actual increase in operating costs whichever is lower.</span></p>

<p class=MsoNormal style='margin-left:25.1pt'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif;color:red'>&nbsp;</span></p>

<p class=MsoNormal style='margin-left:.25in;text-align:justify;text-indent:
-.25in'><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>5.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif;
color:red'>The lessee shall be obliged to contribute towards the operating
costs incurred during the period of this agreement, including any renewal
thereof, by way of monthly payments to the lessor in the amount of the lessee’s
contribution payable in advance together with and in addition to the rental
payable in terms of clause 4 hereof.</span></p>

<p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>6.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>USE
OF THE LEASED PREMISE</span><span style='font-size:10.0pt;line-height:115%;
font-family:"Expert Sans Regular",sans-serif'>S</span></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>6.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall not use the leased PREMISES for any purpose other than <span
style='color:red'>for……………………………..</span> Any change of business or use of the
leased premises shall be subject to the prior written consent of the Lessor. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>6.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
lessee shall be obliged to have the premises complete, stocked and open for
business on the commencement date.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>6.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall not allow or cause to be allowed any obstruction or interference
to the use by others of the common area, which is attributable directly or
indirectly to the manner in which the LESSEE makes use of the leased PREMISES. </span></p>

<p class=MsoNormal style='text-align:justify;line-height:150%'><span
lang=EN-GB style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Toc337545260"></a><a
name="_Ref480704777"><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>7.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>SUBLETTING,
TRANSFER OF OWNERSHIP, CESSION</span></a><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'> AND ASSIGNMENT</span></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><a
name="_Ref480704946"><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>7.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall not cede or assign or mortgage or pledge any of its rights under
this lease or any part hereof, nor sublet the leased PREMISES or any part
thereof, nor allow any person, firm, partnership, close corporation, company or
any other entity to occupy or possess the PREMISES or any part thereof on any
condition whatsoever or for any reason whatsoever, without the LESSOR’s written
consent </span></a><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>which
consent shall not unreasonably be withheld.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Toc337545261"><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>8.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>ADVERTISING
AND SIGNS</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>8.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall not be entitled to affix, paint, erect, install or display any
advertising or other signs (including neon signs) on the windows, doors,
exterior or roof of the leased PREMISES or the building, or anywhere else on
the building/land, other than already affixed to the building on the
commencement date, without the LESSOR’s prior written consent, which consent
shall not be unreasonably withheld or delayed.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Toc337545262"><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>9.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>INSURANCE</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>9.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSOR shall insure the building for the replacement value thereof against all
standard risks relating to the building. The insurance policy shall cover risks
including but not limited to fire, environmental hazards and related risks. The
Parties however agree that the Lessee shall at all times keep in place an
insurance cover for all its fixtures and fittings within the leased premise.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>9.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall not do or omit or keep in or on the leased PREMISES anything or
allow anything to be done or kept in or on the leased PREMISES which in terms
of any fire insurance policy held from time to time by the LESSOR in respect of
the building and/or the leased PREMISES may not be done or kept therein, or
which may render any policy/ies void or voidable and the LESSEE shall comply in
all respects with the terms of any such policy/ies provided that if any premium
payable in respect of any such policy/ies is increased.  </span></p>

<p class=MsoBodyTextIndent style='margin-left:0in;text-align:justify'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><a name="_Toc337545265"><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>10.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>FIXTURES
AND FITTINGS</span></a></h1>

<p class=MsoBodyTextIndent style='margin-left:.25in;text-align:justify;
text-indent:-.25in'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>10.1</span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The LESSEE
shall be entitled from time to time to erect in the leased PREMISES, with the
written consent of the LESSOR, which consent may not be unreasonably withheld
or delayed, such fixtures and fittings (excluding air-conditioning units) as
may be required or necessary for the carrying on of the LESSEE’s business. </span></p>

<p class=MsoBodyTextIndent style='margin-left:.25in;text-align:justify;
text-indent:-.25in'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>10.2</span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'> The LESSEE
shall be required to provide to the Lessor a full list of all the fixtures and
fitting being installed on the leased premises.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545267"><span lang=EN-GB style='font-size:10.0pt;line-height:150%;
font-family:"Expert Sans Regular",sans-serif'>11.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>MAINTENANCE
OF THE LEASED PREMISES</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSEE shall:</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>at
its own cost keep and maintain in good order and condition the leased PREMISES,
without derogating from the generality hereof, shall include all fixtures and
fittings, appurtances, appliances, doors, door handles, locks, keys, entrances
and windows and glass as well as any dedicated air conditioning units (on the
basis set out in this clause) in or serving the interior of the leased PREMISES
and on termination of this lease shall deliver the leased PREMISES to the
LESSOR in the same good order and condition as existed at the commencement date.
 </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>be
responsible for the cleaning of the leased premises, which shall include but
not be restricted to, the removal of all refuse from the leased premises to a
place in the building designated by the LESSOR.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>repair
at its cost any damage caused to the leased premises by forcible entry or
otherwise;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><a name="_Ref480705562"><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>11.1.4<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>in
the event of the LESSEE failing or refusing to maintain or repair the leased
PREMISES or part thereof as provided for in terms of this clause and remaining
in default for a period of <b>7 (seven) days</b> after dispatch by the LESSOR
of a written notice calling on the LESSEE to rectify such default, then without
prejudice to any other rights and remedies which the LESSOR may have in law or
in terms of this agreement the LESSOR shall be entitled to effect the necessary
maintenance or repairs and to claim the reasonable costs so incurred from the
LESSEE;</span></a></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.5<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>ensure
that the exterior of its shop fronts or perimeter glass, whichever is applicable,
to the full height thereof, including the glass, the interior of the PREMISES
and the signs are cleaned and keep the leased PREMISES and all its contents in
a clean, orderly and sanitary condition;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.6<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>not
erect aerials on the roof or exterior walls of the leased PREMISES without in
each instance the LESSOR’s prior written consent which consent may not be
unreasonably withheld or delayed.  Any aerial so installed without such written
consent may be removed by the LESSOR after reasonable notice, other than DSTV
or similar devices;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>11.1.7<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
LESSEE shall not be responsible to maintain, repair and or replace any
structural aspect of the PREMISES, nor shall the LESSEE be responsible to
maintain the exterior facade and walls of the PREMISES.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;line-height:115%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545269"><span style='font-size:10.0pt;line-height:150%;font-family:
"Expert Sans Regular",sans-serif'>12.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>LESSOR’S
ACCESS TO THE LEASED PREMISES</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>12.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
LESSOR shall be entitled:</span></p>

<p class=MsoBodyTextIndent style='margin-left:1.0in;text-align:justify'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>at any time
within business hours during the currency of this lease, due and reasonable
notice having been given subject to the strict security controls of the LESSEE,
to effect any such repairs, alterations, improvements and/or additions to the
leased PREMISES and/or the building as are required by any competent authority
or which the LESSOR may in its discretion decide to carry out (including any
maintenance or repair which the LESSOR effects in terms of clause </span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>15</span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'> above) and for
any such purpose to erect scaffolding, boarding and/or other building equipment
in, at, near or in front of the leased PREMISES, and also such devices as may
be required by law or which the ARCHITECT may certify to be reasonably
necessary for the protection of any person against injury arising out of the
building operations, in such manner as may be reasonably necessary for the
purpose of any of the works aforesaid.  The LESSOR shall further be entitled by
itself, its contractors and sub-contractors, its architect, its quantity
surveyor, its engineer and all artisans and other workmen engaged on the works,
to such rights to the leased PREMISES as may reasonably be necessary for the
purpose aforesaid.  </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>12.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>To
inspect the leased PREMISES for any purpose whatsoever within business hours
with due regard and subject to the LESSEE's security requirements -and
reasonable notice being given prior to access.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;line-height:150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545273"><span style='font-size:10.0pt;line-height:150%;font-family:
"Expert Sans Regular",sans-serif'>13.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>RELOCATION
AND RE-DEVELOPMENT</span></a></h1>

<p class=MsoNormal style='margin-left:.5in;text-align:justify;text-indent:-.5in;
line-height:115%'><span style='font-size:10.0pt;line-height:115%;font-family:
"Expert Sans Regular",sans-serif'>13.1         In case the LESSOR opts to use
the leased premises for another purpose prior to the LESEE commencing business,
the LESSOR shall have the right to relocate the LESEE to new premises at no
costs on the LESSOR provided that the LESSEE shall be given a rent free period
to conduct fit out on the new premises And shall be the same as that which was
granted to the LESSEE at the time of start of the Lease. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>13.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>In the event of
the LESSOR wishing to relocate the LESSEE for redevelopment of the
building/complex/centre, or for such other use for the leased premises then:</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><a name="_Ref337537924"><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>13.1.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
LESSOR shall give the LESSEE <b>Two (2) months’ notice</b> in writing of the
intention to relocate the LESSEE if the relocation is to happen after the LESEE
has commenced business;</span></a></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>13.1.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
LESSEE will have the option to cancel this Agreement within 2 (two) months of
receipt of notice if the proposed PREMISES are considered unsuitable or
inferior to the existing PREMISES and shall vacate the PREMISES after the
expiry of the two (2) months from the date of the notice.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545274"><span style='font-size:10.0pt;line-height:150%;font-family:
"Expert Sans Regular",sans-serif'>14.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>RE-LETTING
OR SALE OF THE LEASED PREMISES</span></a></h1>

<p class=MsoNormal style='margin-left:42.55pt;text-align:justify;line-height:
115%'><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>The
LESSOR shall have the right during the <b>last 1 (one) month</b> prior to the
termination of this lease to exhibit on the leased PREMISES such notices as it
may deem desirable for the purpose of letting or otherwise dealing with the
leased PREMISES and the LESSEE shall, during this period,  or during the period
the building may be for sale, afford to the LESSOR or its authorized
representatives, agents or any prospective LESSEE the right to inspect the
leased PREMISES having due regard to and always subject to the LESSEE's
security provisions and provided reasonable notice has been given to the
LESSEE.</span></p>

<p class=MsoBodyTextIndent style='margin-left:0in;text-align:justify'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:115%'><a
name="_Toc337545276"><span style='font-size:10.0pt;line-height:115%;font-family:
"Expert Sans Regular",sans-serif'>15.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>CHANGE
OF OWNERSHIP, RENOVATION AND REBUILDING</span></a></h1>

<p class=MsoBodyTextIndent style='margin-left:.25in;text-align:justify;
text-indent:-.25in;line-height:115%'><span lang=EN-ZA style='font-family:"Expert Sans Regular",sans-serif;
color:black'>15.1</span><span lang=EN-ZA style='font-family:"Expert Sans Regular",sans-serif;
color:black'>Should the LESSOR at any time during the currency of this lease
dispose of or sell the property of which the leased premises form part or any
part thereof, or should any of the holders of the shares in the LESSOR  sell
such of those shares with the result that the purchaser/s thereof acquire/s
control of the LESSOR, then notwithstanding anything to the contrary elsewhere
contained or implied herein; it is specifically agreed that in any of the
foregoing circumstances, the LESSEE shall be bound by the LESSOR , and that
this lease shall continue in full force and effect, binding the LESSEE to the
new LESSOR . To the extent necessary, the LESSEE hereby consents to the
assignment of this lease in order to give effect to the aforegoing. </span></p>

<p class=MsoBodyTextIndent style='margin-left:0in;text-align:justify;
line-height:115%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:115%'><a
name="_Ref337538045"></a><a name="_Toc337545277"><span style='font-size:10.0pt;
line-height:115%;font-family:"Expert Sans Regular",sans-serif'>16.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>BREACH
OF THE LEASE</span></a></h1>

<p class=MsoNormal>&nbsp;</p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-ZA
style='font-family:"Expert Sans Regular",sans-serif;color:black'>16.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-ZA style='font-family:"Expert Sans Regular",sans-serif;
color:black'>The following shall constitute events of default (each such event
being hereinafter referred to as an “Event of Default”):</span></p>

<p class=MsoBodyTextIndent style='text-align:justify;line-height:115%'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><a name="_Ref480706429"><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>16.1.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>if
the Lessee fails to pay any amount due by it in terms of this Agreement, on due
date, and fails to remedy such breach within a period of 30 (thirty) days after
the giving of written notice to that effect to it by the other party; or</span></a></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>if
either party to this Agreement commits any other material breach of any
condition of this Agreement and fails to remedy that breach within 30 (thirty)
days after the receipt of such notice.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.65in;line-height:115%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>Should
the following occur in respect of either party: </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-indent:-49.6pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.3.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>it
carries on business recklessly, with gross negligence, with the intent to
defraud or for fraudulent purposes; </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-indent:-49.6pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.3.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>it
carries on business or trades under insolvent circumstances; </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-indent:-49.6pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.3.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>it
receives a notice from the Registrar of Companies to show cause why it should
be permitted to continue carrying on its business, or to trade; or </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-indent:-49.6pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.1.3.4<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>an
application to court for an administration order against it has been made.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:115%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>16.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>While
for any reason or on any ground the LESSEE occupies the leased PREMISES and the
LESSOR disputes its right to do so, then, until the dispute is resolved,
whether by settlement, arbitration or litigation, the LESSEE shall
(notwithstanding that the LESSOR may contend that this lease is no longer in
force) continue to pay (without prejudice to its rights) an amount equivalent
to the monthly rent provided for in this lease. </span></p>

<p class=Heading2New style='margin-bottom:0in;line-height:115%'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><span
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>17.0<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>DISPUTE
RESOLUTION AND GOVERNING LAW</span></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>17.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>A dispute which arises in regard to:</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><a name="_Ref480706388"><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>17.1.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
interpretation of; or</span></a></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>17.1.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
carrying into effect of; or</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>17.1.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>any
of the parties’ rights and obligations arising from; or</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>17.1.4<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
termination or purported termination of or arising from the termination of; or</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>17.1.5<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>the
rectification or proposed rectification of this agreement, or out of or
pursuant to this agreement shall be submitted to a court with competent jurisdiction
in Tanzania  </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.5in;text-indent:-40.8pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>17.1.6<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
law that shall govern any dispute arising from this agreement shall be
Tanzanian Law.</span></p>

<p class=MsoBodyTextIndent style='margin-left:0in;text-align:justify'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545279"><span style='font-size:10.0pt;line-height:150%;font-family:
"Expert Sans Regular",sans-serif'>18.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>LOADING
ZONES</span></a></h1>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>18.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>All loading, delivery and unloading of goods,
merchandise, supplies and fixtures to and from the leased premises shall be
done only at such times, in the areas and through the entrances designated for
these purposes by the LESSOR from time to time and shall be subject to such
rules and regulations as in the discretion of the LESSOR are necessary for the
proper administration of the leased premises, the building and / or the
property.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>18.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>The LESSEE shall ensure that vehicles driven or used by
it or its principals, servants, directors, licensees, contractors, suppliers or
invitees shall not obstruct the free flow of traffic, the entrances or exits of
the driveway(s) or the pedestrian entrances to the property, the building or
any premises therein.</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt;line-height:150%'><a
name="_Toc337545284"><span style='font-size:10.0pt;line-height:150%;font-family:
"Expert Sans Regular",sans-serif'>19.0<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>NOTICES</span></a><span
style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>
AND COMMUNICATIONS</span></h1>

<p class=Heading2New style='margin-left:.25in;text-indent:-.25in;line-height:
150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>19.1</span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>For all purposes of arising out of this Agreement, there
shall be two kinds of notices;</span></p>

<p class=Heading2New style='margin-left:1.0in;line-height:150%'><b><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'>19.1.1 notice in respect to default in payment of rent and/or security
deposit</span></b></p>

<p class=Heading2New style='margin-left:1.0in;line-height:150%'><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'>In the event the LESSEE does not timely pay the agreed rent and/or the
security deposit, the LESSOR shall issue a notice of  two (2) weeks (fourteen (14)
days) to the LESSEE to rectify such breach and failure of which the LESSOR
shall have a right to automatically terminate the agreement without further
notice. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:108.5pt;text-indent:-.5in;line-height:150%'><b><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>19.1.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><b><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'>notice in respect to other matters relating to the lease or any other
form of breach </span></b></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:1.0in;line-height:150%'><span style='font-family:"Expert Sans Regular",sans-serif;
layout-grid-mode:line'>Either party may give notice to the other for a period
of 30 days for purposes of rectification of such breach and failure of which,
either party shall have the right to terminate the agreement. </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:108.5pt;text-indent:-.5in;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>19.1.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'> Any notices given in terms of this Agreement shall be in writing.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:108.5pt;text-indent:-.5in;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>19.1.4<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'>All notices shall be sent to the physical address of each party</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:42.55pt;line-height:150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<h1 style='margin-left:42.55pt;text-indent:-42.55pt'><span style='font-size:
10.0pt;font-family:"Expert Sans Regular",sans-serif'>20<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>PAYMENT
OF TAXES</span></h1>

<p class=LightList-Accent51 style='margin-left:0in'><span style='font-family:
"Expert Sans Regular",sans-serif;layout-grid-mode:line'>&nbsp;</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>20.1<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>Value
Added Tax (VAT) shall have the meaning provided under the applicable VAT laws.
Any liability for the payment of Value Added Tax shall be borne by the LESSEE. Should
the rate at which VAT is leviable alter during the subsistence of this Lease or
any renewal thereof<span style='color:black'>, such alteration shall be applied
to the basic rental, operating cost and any other relevant charge.</span> </span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>20.2<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
Stamp Duty payable in connection with this lease shall be borne by the LESSEE
in accordance to the Stamp Duty Act, CAP 189 R.E. 2006.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:78.0pt;text-indent:-35.45pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:line'>20.3<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
lessee further undertakes to deduct withholding tax from the rent payable and
upon such payment, the Lessee shall provide proof of payment of such payment as
well as the withholding tax certificates.</span></p>

<p class=Heading2New style='margin-left:61.25pt;text-indent:-25.0pt;line-height:
150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>20.4<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif;layout-grid-mode:
line'>    Future Taxes and Assessments; Each party shall be responsible for the
payment of any future taxes and assessments that may be imposed with respect to
the lease of the premises provided that payment of such taxes or assessments
shall be in accordance with the law introducing such taxes.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:.5in;text-indent:-.25in;line-height:150%'><b><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>21.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span></b><b><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>INTEREST
AND DELAYED PAYMENTS</span></b></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:39.0pt;text-indent:-21.0pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>21.1</span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>After serving
the lessee a 30 days prior notice, the lessee shall be liable for interest on
all over due amounts payable under this agreement at the rate of…… per month
reckoned from the due dates of such amounts until they are respectively paid.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:39.0pt;text-indent:-21.0pt;line-height:150%'><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>21.2</span><span
lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The Lessor
shall within a period 14 days of any delay by the Lessee to pay for the rent or
the service charges, to lock the access doors to the leased premises until such
a time when the outstanding rent or service charge is duly paid.
Notwithstanding the provisions of this agreement, the rent shall continue to
accrue until when the Lessee pays up for the same.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:.5in;text-indent:-.25in;line-height:150%'><b><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>22.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span></b><b><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>LIMITATION
OF LIABILITY</span></b></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:.5in;line-height:150%'><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>The
Lessor shall not be responsible for any damage to or loss of any stock- in-
trade equipment, machinery, raw materials, papers or other articles kept in the
premises, leakages or the interruption of power or services or vandalism or for
any other cause whatsoever, nor shall the lessor be responsible for any
personal injury which may be sustained in or about the premises by any of the
directors, servants, agents, customers or invitees of the lessee or any other
person whatsoever . The lessee shall have no claim for damages against the
lessor and may not withhold or delay any payment due to the lessor by reason
directly or indirectly of breach by the lessor of any of its obligations under
this lease.</span></p>

<p class=Heading2New style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:.5in;text-indent:-.25in;line-height:150%'><b><span lang=EN-GB
style='font-family:"Expert Sans Regular",sans-serif'>23.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;
</span></span></b><b><span lang=EN-GB style='font-family:"Expert Sans Regular",sans-serif'>TERMINATION
AND CONSEQUENCES</span></b></p>

<p class=MsoNormal style='margin-left:39.0pt;text-align:justify;text-indent:
-21.0pt;line-height:115%'><span style='font-size:10.0pt;line-height:115%;
font-family:"Expert Sans Regular",sans-serif'>23.1<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Either
party may terminate this agreement at any time after the signing of this
agreement in accordance with either of the following;</span></p>

<p class=MsoTableMediumGrid1Accent2CxSpFirst style='margin-left:75.75pt;
text-align:justify;text-indent:-.25in;line-height:115%'><span lang=EN-GB
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>a)<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Failure
by the LESSEE to commence business on the commencement date as indicated in
this agreement.</span></p>

<p class=MsoTableMediumGrid1Accent2CxSpMiddle style='margin-left:75.75pt;
text-align:justify;text-indent:-.25in;line-height:115%'><span lang=EN-GB
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>b)<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Failure
to timely pay in full the security deposit after the signing of this agreement </span></p>

<p class=MsoTableMediumGrid1Accent2CxSpMiddle style='margin-left:75.75pt;
text-align:justify;text-indent:-.25in;line-height:115%'><span lang=EN-GB
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>c)<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Failure
to timely pay rent for the lease of the premises.</span></p>

<p class=MsoTableMediumGrid1Accent2CxSpMiddle style='margin-left:75.75pt;
text-align:justify;text-indent:-.25in;line-height:115%'><span lang=EN-GB
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>d)<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Upon
the expiration of the duration of the agreement. </span></p>

<p class=MsoTableMediumGrid1Accent2CxSpLast style='margin-left:75.75pt;
text-align:justify;text-indent:-.25in;line-height:115%'><span lang=EN-GB
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>e)<span
style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp; </span></span><span
lang=EN-GB style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Upon
the issuance of <b>a one-month notice</b> by either party indicating the
intention to terminate the agreement.</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-left:39.0pt;text-align:justify;text-indent:
-21.0pt;line-height:115%'><span style='font-size:10.0pt;line-height:115%;
font-family:"Expert Sans Regular",sans-serif'>23.2<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>It
is further agreed by both parties that in the event the Lessor for any reason
terminates this agreement (except for failure to pay the total rent as
stipulated above or a breach of a condition as stipulated under this Lease
Agreement, the Lessor herein irrevocably undertakes to refund Rent for the
unoccupied period. The refund shall be done within seven (7) days after the
handover of the leased premises to the LESSOR.</span></p>

<p class=MsoNormal style='margin-left:39.0pt;text-align:justify;line-height:
115%'><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-left:39.0pt;text-align:justify;text-indent:
-21.0pt;line-height:115%'><span style='font-size:10.0pt;line-height:115%;
font-family:"Expert Sans Regular",sans-serif'>23.3<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>The
parties further agree that after the termination of this agreement, the Lessee
shall have to reinstate the leased premises to the same good order and
condition as the leased premises were during the signing of the lease
agreement. That prior to the hand over of the premises, the Lessor shall first
inspect the premises to confirm that the same has been restored in its original
condition as it was at the date of first signing the lease agreement.</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-left:.5in;text-align:justify;text-indent:-.25in;
line-height:115%'><span style='font-size:10.0pt;line-height:115%;font-family:
"Expert Sans Regular",sans-serif;color:black'>24.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></span><b><span style='font-size:10.0pt;line-height:115%;font-family:
"Expert Sans Regular",sans-serif;color:black'>GOVERNING LAW AND JURISDICTION</span></b></p>

<p class=MsoNormal style='margin-left:40.5pt;text-align:justify;line-height:
115%'><span style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif;
color:black'>This agreement shall be governed an construed in accordance with
the laws of the United Republic of Tanzania. Any dispute that may arise with
respect to the performance of this agreement shall be subject to the
Court/Tribunal with the necessary Jurisdiction within the United Republic of
Tanzania.</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal><span style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'><br
clear=all style='page-break-before:always'>
</span></b>

<p class=MsoNormal style='text-align:justify'><b><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>IN WITNESS WHEREOF</span></b><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>, the
parties hereto have caused this Agreement to be signed in their respective
names/titles as of the day and year first above appearing.</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>SEALED with the COMMON SEAL of                )</span></p>

<p class=MsoNormal style='text-align:justify'><b><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>SYSTEMAX LIMITED</span></b><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>
            )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>and delivered in the presence of
us                                 )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>This _______ day of
________________ 2020             )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Signature……………………………………………………………………..:
</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Name:
………………………………………………………………………..</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Address:
…………………………………………………………………….</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><b><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Qualification:
Director/Authorised Signatory</span></b></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Signature:
………………………………………………………………</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Name:
……………………………………………………………………..</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Address:
……………………………………………………………….</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><b><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Qualification:
Director/Authorised Signatory</span></b></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify'><a name="_Toc337545290"><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>SEALED
with the COMMON SEAL of                )</span></a></p>

<p class=MsoNormal style='text-align:justify'><b><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>……………………………………………………..</span></b><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>
            )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>and delivered in the presence of
us                                 )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>This _______ day of
________________ 2020             )</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify'><span style='font-size:10.0pt;
font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Signature……………………………………………………………………..:
</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Name:
………………………………………………………………………..</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Address:
…………………………………………………………………….</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><b><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Qualification:
Director/Authorised Signatory</span></b></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Signature:
………………………………………………………………</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Name:
……………………………………………………………………..</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Address:
……………………………………………………………….</span></p>

<p class=MsoNormal style='text-align:justify;line-height:115%'><b><span
style='font-size:10.0pt;line-height:115%;font-family:"Expert Sans Regular",sans-serif'>Qualification:
Director/Authorised Signatory</span></b></p>

<span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'><br
clear=all style='page-break-before:always'>
</span>

<p class=MsoNormal align=center style='text-align:center'><b><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>SCHEDULE</span></b><b><span
style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'> 1</span></b></p>

<p class=MsoNormal align=center style='text-align:center'><span
style='font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>

<table class=MsoNormalTable border=1 cellspacing=0 cellpadding=0 align=left
 width=664 style='border-collapse:collapse;border:none;margin-left:6.75pt;
 margin-right:6.75pt'>
 <tr style='height:56.5pt'>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:56.5pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>1.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border:solid windowtext 1.0pt;
  border-left:none;padding:0in 5.4pt 0in 5.4pt;height:56.5pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>PARTIES</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border:solid windowtext 1.0pt;
  border-left:none;padding:0in 5.4pt 0in 5.4pt;height:56.5pt'>
  <p class=MsoNormal style='margin-left:34.5pt;text-align:justify;line-height:
  150%'><b><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='margin-left:34.5pt;text-align:justify;text-indent:
  -34.5pt;line-height:150%'><b><span style='font-size:10.0pt;line-height:150%;
  font-family:"Expert Sans Regular",sans-serif'>1.1.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span></b><b><span style='font-size:10.0pt;line-height:150%;
  font-family:"Expert Sans Regular",sans-serif'>,,,,,,,,,,,,,,,,,,,,,,,, (LESSEE)</span></b></p>
  <p class=TextNormalCentre align=left style='text-align:left'><span
  lang=EN-ZA>&nbsp;</span></p>
  <p class=TextNormalCentre align=left style='margin-left:0in;text-align:left'><span
  lang=EN-ZA>                          P.O. Box  </span><span lang=EN-ZA
  style='line-height:150%;font-family:"Calibri",sans-serif'>,,,,,,,,,,,,,, </span><span
  lang=EN-ZA>Dar es salaam</span></p>
  <p class=TextNormalCentre><span lang=EN-ZA>&nbsp;</span></p>
  <p class=MsoNormal style='margin-left:34.5pt;text-align:justify;text-indent:
  -34.5pt;line-height:150%'><b><span style='font-size:10.0pt;line-height:150%;
  font-family:"Expert Sans Regular",sans-serif'>1.2.<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span></b><b><span style='font-size:10.0pt;line-height:150%;
  font-family:"Expert Sans Regular",sans-serif'>SYSTEMAX LIMITED (LESSOR)</span></b></p>
  <p class=MsoNormal style='margin-left:34.5pt;text-align:justify;line-height:
  150%'><b><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>
  Registration No. 91535</span></b></p>
  <p class=TextNormalCentre><span lang=DE>P.O. Box  10848, Dar es salaam</span></p>
  <p class=TextNormalCentre><span lang=DE>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span lang=FR-BE
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>2.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>BUILDING</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><span lang=EN-GB style='font-size:11.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span lang=EN-GB style='font-size:11.0pt;font-family:"Expert Sans Regular",sans-serif'>Plot
  No. 119 MWAI KIBAKI RD</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>3.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>PROPERTY</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span lang=EN-GB
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Plot
  No. 119 Mwai Kibaki Rd</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>4.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>PREMISES</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span lang=EN-GB
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>GROUND
  FLOOR </span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>5.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>RENTABLE
  AREA OF THE PREMISES</span></b></p>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal><b><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>Approximately
   ,,,, square meters</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>6.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>LEASE PERIOD</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'> </span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>a)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Three
  (3) year</span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>b)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Beneficial
  Occupation Date:              <b><span style='color:red'>16<sup>th</sup></span></b><span
  style='color:red'> /<b> September</b>/2020      </span></span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  color:red'>c)<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif'>Commencement Date:        <b><span
  style='color:red'>1<sup>st</sup></span></b><span style='color:red'> /October/2020</span></span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  color:red'>d)<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif;color:red'>Termination Date: 30<sup>th</sup>/September/2021                      </span></p>
  <p class=MsoNormal style='margin-left:.5in;line-height:150%'><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>                </span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>7.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>RENTAL AND
  SERVICE CHARGE</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-left:3.7pt;text-indent:-3.7pt;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Rental  and
  service fees shall apply as below;</span></p>
  <p class=LightList-Accent51 style='text-align:justify;text-indent:-.25in;
  line-height:150%'><span style='font-size:10.0pt;line-height:150%;font-family:
  Symbol'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif'>USD ,,,,, and USD ,,,,,, Service charge per
  month. The total service charge payable shall be USD<b> </b>,,,,,,,, per month
  payable in advance yearly.</span></p>
  <p class=LightList-Accent51 style='text-align:justify;text-indent:-.25in;
  line-height:150%'><span style='font-size:10.0pt;line-height:150%;font-family:
  Symbol'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif'>Apportion of the actual costs incurred will
  be done every six months. An apportionment schedule showing the total
  apportionment for each unit will be provided and any difference between the
  initial payment and the actuals either credited or debited to the individual
  accounts.</span></p>
  <p class=LightList-Accent51 style='text-align:justify;text-indent:-.25in;
  line-height:150%'><span style='font-size:10.0pt;line-height:150%;font-family:
  Symbol'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif'>The service charge will be subject to
  adjustment either up or down at the end of each accounting year following an
  assessment of the building’s actual outgoings.</span></p>
  <p class=LightList-Accent51 style='text-align:justify;text-indent:-.25in;
  line-height:150%'><span style='font-size:10.0pt;line-height:150%;font-family:
  Symbol'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  </span></span><span style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif'>The electricity for the common areas shall
  be shared in accordance with the proportion of the space occupied by all the
  tenants in the building where the leased premises are situated.</span></p>
  <p class=LightList-Accent51 style='text-align:justify;line-height:150%'><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=LightList-Accent51 style='line-height:150%'><span style='font-size:
  10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>8.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>&nbsp;</span></b></h4>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>ELECTRICITY CHARGES</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>……………………………………</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>9.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>&nbsp;</span></b></h4>
  <p class=MsoNormal><span lang=EN-GB>&nbsp;</span></p>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>OTHER COSTS</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><u><span style='font-size:
  10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'><span
   style='text-decoration:none'>&nbsp;</span></span></u></b></p>
  <p class=MsoNormal style='line-height:150%'><b><u><span style='font-size:
  10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'><span
   style='text-decoration:none'>&nbsp;</span></span></u></b></p>
  <p class=MsoNormal style='line-height:150%'><b><u><span style='font-size:
  10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Additional
  Charges</span></u></b><span style='font-size:10.0pt;line-height:150%;
  font-family:"Expert Sans Regular",sans-serif'> (From the commencement date to
  the termination date)</span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>a)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><b><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>10.1
  <u>Municipal Charges</u>:</span></b><span style='font-size:10.0pt;line-height:
  150%;font-family:"Expert Sans Regular",sans-serif'> The LESSEE’s pro rata
  share of municipal charges if any.</span></p>
  <p class=MsoNormal style='margin-left:.5in;line-height:150%'><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>10.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>PARKING</span></b></p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>a)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Number
  of open parking: 1</span></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>b)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Number
  of loading bays: 2</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>11.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>&nbsp;</span></b></h4>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>HOURS OF ACCESS AND EGRESS</span></b></h4>
  <p class=MsoNormal>&nbsp;</p>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='margin-left:.5in;text-indent:-.25in;line-height:
  150%'><b><span style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>a)<span
  style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span></b><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>The
  premises will remain accessible within normal business hours.</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>13.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4><b><span lang=EN-GB style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif;font-style:normal'>&nbsp;</span></b></h4>
  <h4><b><span lang=EN-GB style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif;font-style:normal'>LESSOR BANK ACCOUNT
  NUMBER</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Account Name:
  SYSTEMAX LIMITED</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Bank Name: KCB
  BANK TANZANIA LIMITED</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Account
  Number:330 124 1670</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Currency (USD)</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Branch:
  OYSTERBAY</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>Swift Code:KCBLTZTZ</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>15.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4><b><span lang=EN-GB style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif;font-style:normal'>&nbsp;</span></b></h4>
  <h4><b><span lang=EN-GB style='font-size:10.0pt;line-height:150%;font-family:
  "Expert Sans Regular",sans-serif;font-style:normal'>LESSOR VAT NR</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>40-012529-B</span></p>
  </td>
 </tr>
 <tr style='height:107.2pt'>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt;height:107.2pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>16.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:107.2pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>&nbsp;</span></b></h4>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>PURPOSE FOR WHICH PREMISES ARE LET</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:107.2pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal style='text-align:justify;line-height:150%'><span
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>…………………………………</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>17.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>&nbsp;</span></b></h4>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=EN-GB
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>C0ST OF IMPROVEMENT</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>N/A</span></p>
  <p class=MsoNormal style='line-height:150%'><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>18.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=FR-BE
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>DOMICILUM CITANDI ET EXECUTANDI OF LESSOR</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>Address:
  GROUND FLOOR, PMS Mall, Mwai Kibaki Rd, Dar Es Salaam</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>
  </span><span lang=DE style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>P.O.Box
  10848 Dar Es Salaam</span></p>
  <p class=MsoNormal><span lang=DE style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span lang=DE style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=37 valign=top style='width:27.8pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='line-height:150%'><b><span lang=DE
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  <p class=MsoNormal style='line-height:150%'><b><span style='font-size:10.0pt;
  line-height:150%;font-family:"Expert Sans Regular",sans-serif'>19.</span></b></p>
  </td>
  <td width=197 valign=top style='width:147.7pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><span lang=FR-BE>&nbsp;</span></p>
  <h4 style='margin-left:0in;text-indent:0in'><b><span lang=FR-BE
  style='font-size:10.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif;
  font-style:normal'>ADDRESS OF LESSEE</span></b></h4>
  </td>
  <td width=430 valign=top style='width:322.6pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal><span lang=FR-BE style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span lang=FR-BE style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>Address:
  - P.O.Box ,,,,,,,,,,,,,,,,,,,,,,, Dar es Salaam</span></p>
  <p class=MsoNormal><span style='font-size:10.0pt;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></p>
  </td>
 </tr>
</table>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='margin-left:.25in;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='line-height:150%'><b><span style='font-size:11.0pt;
line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='line-height:150%'><b><span style='font-size:11.0pt;
line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='line-height:150%'><b><span style='font-size:11.0pt;
line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='line-height:150%'><b><span style='font-size:11.0pt;
line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal style='line-height:150%'><b><span style='font-size:11.0pt;
line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>SCHEDULE
2</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>LEASE
SPACE PLAN LAY OUT AND DRAWING</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>SCHEDULE
3</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>RENT
PAYABLE PER YEAR</span></b></p>

<table class=MsoNormalTable border=1 cellspacing=0 cellpadding=0
 style='border-collapse:collapse;border:none'>
 <tr>
  <td width=73 valign=top style='width:55.05pt;border:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>S/N</span></b></p>
  </td>
  <td width=255 valign=top style='width:191.35pt;border:solid windowtext 1.0pt;
  border-left:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>YEARS</span></b></p>
  </td>
  <td width=322 valign=top style='width:241.4pt;border:solid windowtext 1.0pt;
  border-left:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>TOTAL
  RENT AMOUNT</span></b></p>
  </td>
 </tr>
 <tr>
  <td width=73 valign=top style='width:55.05pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>1</span></b></p>
  </td>
  <td width=255 valign=top style='width:191.35pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>YEAR
  1</span></b></p>
  </td>
  <td width=322 valign=top style='width:241.4pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  </td>
 </tr>
 <tr>
  <td width=73 valign=top style='width:55.05pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>2</span></b></p>
  </td>
  <td width=255 valign=top style='width:191.35pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>YEAR
  2</span></b></p>
  </td>
  <td width=322 valign=top style='width:241.4pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  </td>
 </tr>
 <tr>
  <td width=73 valign=top style='width:55.05pt;border:solid windowtext 1.0pt;
  border-top:none;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>3</span></b></p>
  </td>
  <td width=255 valign=top style='width:191.35pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>YEAR
  3</span></b></p>
  </td>
  <td width=322 valign=top style='width:241.4pt;border-top:none;border-left:
  none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
  style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>
  </td>
 </tr>
</table>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>INVENTORY
OF THE LEASED PREMISES </span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><b><span
style='font-size:11.0pt;line-height:150%;font-family:"Expert Sans Regular",sans-serif'>&nbsp;</span></b></p>

</div>

</body>

</html>
