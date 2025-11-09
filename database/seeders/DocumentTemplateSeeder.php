<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentTemplate;

class DocumentTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criminal Record Certificate Template
        DocumentTemplate::updateOrCreate(
            ['slug' => 'criminal-record-certificate'],
            [
                'name' => 'Criminal Record Certificate',
                'type' => 'criminal_record',
                'description' => 'Lebanese Criminal Record Certificate (بيان السجل العدلي رقم ٢) - Official document from the General Directorate of Internal Security Forces',
                'image_path' => null, // Will be uploaded later
                'html_content' => $this->getCriminalRecordHTML(),
                'css_content' => $this->getCriminalRecordCSS(),
                'fields' => [
                    ['name' => 'logo_image', 'label' => 'Logo Image URL', 'type' => 'text', 'description' => 'URL or path to the logo image'],
                    ['name' => 'reference_number', 'label' => 'Reference Number', 'type' => 'text'],
                    ['name' => 'name', 'label' => 'Name (الاسم)', 'type' => 'text'],
                    ['name' => 'father_name', 'label' => 'Father\'s Name (اسم الأب)', 'type' => 'text'],
                    ['name' => 'mother_name', 'label' => 'Mother\'s Name (اسم الأم)', 'type' => 'text'],
                    ['name' => 'date_of_birth', 'label' => 'Date of Birth', 'type' => 'date'],
                    ['name' => 'place_of_birth', 'label' => 'Place of Birth (محل الولادة)', 'type' => 'text'],
                    ['name' => 'registration_number', 'label' => 'Registration Number (رقم القيد)', 'type' => 'text'],
                    ['name' => 'registration_place', 'label' => 'Registration Place (مكان القيد)', 'type' => 'text'],
                    ['name' => 'gender', 'label' => 'Gender (الجنس)', 'type' => 'select', 'options' => ['ذكر' => 'ذكر', 'أنثى' => 'أنثى']],
                    ['name' => 'nationality', 'label' => 'Nationality (الجنسية)', 'type' => 'text'],
                    ['name' => 'request_date', 'label' => 'Request Date', 'type' => 'date'],
                    ['name' => 'request_location', 'label' => 'Request Location', 'type' => 'text'],
                    ['name' => 'officer_name', 'label' => 'Officer Name', 'type' => 'text'],
                    ['name' => 'issue_date', 'label' => 'Issue Date', 'type' => 'date'],
                    ['name' => 'office_head', 'label' => 'Office Head Name', 'type' => 'text'],
                    ['name' => 'document_number', 'label' => 'Document Number', 'type' => 'text'],
                ],
                'is_active' => true,
            ]
        );

        // Birth Certificate Template
        DocumentTemplate::updateOrCreate(
            ['slug' => 'birth-certificate'],
            [
                'name' => 'Birth Certificate',
                'type' => 'birth_certificate',
                'description' => 'Lebanese Birth Certificate (وثيقة ولادة) - Official document from the Ministry of Interior and Municipalities',
                'image_path' => null, // Will be uploaded later
                'html_content' => $this->getBirthCertificateHTML(),
                'css_content' => $this->getBirthCertificateCSS(),
                'fields' => [
                    ['name' => 'logo_image', 'label' => 'Logo Image URL', 'type' => 'text', 'description' => 'URL or path to the logo image'],
                    ['name' => 'id_card_number', 'label' => 'Identity Card Number (رقم تذكرة الهوية المتسار)', 'type' => 'text'],
                    ['name' => 'newborn_name', 'label' => 'Name of Newborn (اسم المولود)', 'type' => 'text'],
                    ['name' => 'place_of_birth', 'label' => 'Place of Birth (محل الولادة)', 'type' => 'text'],
                    ['name' => 'district', 'label' => 'District (قضاء)', 'type' => 'text'],
                    ['name' => 'gender', 'label' => 'Gender (الجنس)', 'type' => 'select', 'options' => ['ذكر' => 'ذكر', 'أنثى' => 'أنثى']],
                    ['name' => 'birth_hour', 'label' => 'Birth Hour (الساعة)', 'type' => 'text'],
                    ['name' => 'birth_minute', 'label' => 'Birth Minute (الدقيقة)', 'type' => 'text'],
                    ['name' => 'birth_day', 'label' => 'Birth Day (اليوم)', 'type' => 'text'],
                    ['name' => 'birth_month', 'label' => 'Birth Month (الشهر)', 'type' => 'text'],
                    ['name' => 'birth_year', 'label' => 'Birth Year (السنة)', 'type' => 'text'],
                    ['name' => 'father_name', 'label' => 'Father Name (اسم الوالد)', 'type' => 'text'],
                    ['name' => 'father_birth_date', 'label' => 'Father Birth Date (تاريخ ولادة الوالد)', 'type' => 'date'],
                    ['name' => 'father_profession', 'label' => 'Father Profession (نوع عمل الوالد)', 'type' => 'text'],
                    ['name' => 'father_residence', 'label' => 'Father Residence (محل سكن الوالد)', 'type' => 'text'],
                    ['name' => 'mother_name', 'label' => 'Mother Name (اسم الوالدة)', 'type' => 'text'],
                    ['name' => 'mother_birth_date', 'label' => 'Mother Birth Date (تاريخ ولادة الوالدة)', 'type' => 'date'],
                    ['name' => 'mother_residence', 'label' => 'Mother Residence (محل سكن الوالدة)', 'type' => 'text'],
                    ['name' => 'register_number', 'label' => 'Register Number (رقم السجل)', 'type' => 'text'],
                    ['name' => 'register_type', 'label' => 'Register Type and Sect (نوع السجل والمذهب)', 'type' => 'text'],
                    ['name' => 'issue_date', 'label' => 'Issue Date', 'type' => 'date'],
                ],
                'is_active' => true,
            ]
        );

        // Family Registration Statement Template
        DocumentTemplate::updateOrCreate(
            ['slug' => 'family-registration-statement'],
            [
                'name' => 'Family Registration Statement',
                'type' => 'family_registration',
                'description' => 'Lebanese Family Registration Statement (بيان قيد عائلي / اخراج القيد العائلي) - Official document from the Directorate General of Civil Status',
                'image_path' => null,
                'html_content' => $this->getFamilyRegistrationHTML(),
                'css_content' => $this->getFamilyRegistrationCSS(),
                'fields' => [
                    ['name' => 'logo_image', 'label' => 'Logo Image URL', 'type' => 'text'],
                    ['name' => 'census_year', 'label' => 'Census Year (سنة الإحصاء)', 'type' => 'text'],
                    ['name' => 'district', 'label' => 'District (القضاء)', 'type' => 'text'],
                    ['name' => 'registration_place', 'label' => 'Registration Place (محل القيد)', 'type' => 'text'],
                    ['name' => 'registration_number', 'label' => 'Registration Number (رقم القيد)', 'type' => 'text'],
                    ['name' => 'applicant_name', 'label' => 'Applicant Name (اسم مقدم الطلب)', 'type' => 'text'],
                    ['name' => 'applicant_surname', 'label' => 'Applicant Surname (شهرة مقدم الطلب)', 'type' => 'text'],
                    ['name' => 'applicant_id_number', 'label' => 'Applicant ID Number (رقم بطاقة الهوية)', 'type' => 'text'],
                    ['name' => 'issue_date', 'label' => 'Issue Date (تاريخ الإصدار)', 'type' => 'date'],
                    ['name' => 'page_number', 'label' => 'Page Number (رقم الصفحة)', 'type' => 'text'],
                    ['name' => 'total_pages', 'label' => 'Total Pages (عدد الصفحات)', 'type' => 'text'],
                ],
                'is_active' => true,
            ]
        );
    }

    private function getCriminalRecordHTML(): string
    {
        return <<<'HTML'
<div class="criminal-record-document">
    <!-- Header -->
    <div class="document-header">
        <div class="header-logo">
            {{#if logo_image}}
                <img src="{{logo_image}}" alt="قوى الأمن الداخلي" class="logo-image">
            {{else}}
                <!-- Fallback: Placeholder for logo -->
                <div class="logo-placeholder">
                    <div class="logo-placeholder-text">Logo</div>
                </div>
            {{/if}}
        </div>
        <div class="header-text">
            <div class="org-name">المديرية العامة لقوى الأمن الداخلي</div>
            <div class="org-sub">قيادة الشرطة القضائية</div>
            <div class="org-sub">مكتب السجل العدلي</div>
        </div>
    </div>

    <!-- Document Title -->
    <div class="document-title">
        <div class="title-main">طلب</div>
        <div class="title-sub">بيان السجل العدلي رقم {{document_number_arabic}} ({{document_number_text}})</div>
    </div>

    <!-- Reference Number -->
    <div class="reference-number">
        <span class="ref-box"></span>
        <div>
            <span class="ref-label">رقم:</span>
            <span class="ref-value">{{reference_number}}</span>
        </div>
    </div>

    <!-- Personal Information Section -->
    <div class="personal-info-section">
        <table class="info-table">
            <tr>
                <td class="label-cell">الاسم</td>
                <td class="value-cell">{{name}}</td>
            </tr>
            <tr>
                <td class="label-cell">اسم الأب</td>
                <td class="value-cell">{{father_name}}</td>
            </tr>
            <tr>
                <td class="label-cell">اسم الأم</td>
                <td class="value-cell">{{mother_name}}</td>
            </tr>
            <tr>
                <td class="label-cell">التاريخ ومحل الولادة</td>
                <td class="value-cell">{{date_of_birth}} {{place_of_birth}}</td>
            </tr>
            <tr>
                <td class="label-cell">رقم ومكان القيد</td>
                <td class="value-cell">{{registration_number}} {{registration_place}}</td>
            </tr>
            <tr>
                <td class="label-cell">الجنس</td>
                <td class="value-cell">{{gender}}</td>
            </tr>
            <tr>
                <td class="label-cell">الجنسية</td>
                <td class="value-cell">{{nationality}}</td>
            </tr>
        </table>
        
        <div class="request-info">
            <span>في {{request_location}} تاريخ {{request_date}}</span>
        </div>
        
        <div class="officer-signature">
            <span>{{officer_name}}</span>
            <div class="signature-line"></div>
        </div>
    </div>

    <!-- Criminal Records Section -->
    <div class="criminal-records-section">
        <div class="section-title">السوابق العدلية (بيان رقم {{document_number_arabic}}) المتعلقة بالشخص الوارد ذكره أعلاه</div>
        
        <table class="records-table">
            <thead>
                <tr>
                    <th>تاريخ الحكم</th>
                    <th>المحكمة الصادر عنها الحكم</th>
                    <th>نوع الجرم ومدة العقوبة</th>
                </tr>
            </thead>
            <tbody>
                {{#if has_criminal_records}}
                    {{#each criminal_records}}
                    <tr>
                        <td>{{judgment_date}}</td>
                        <td>{{court_name}}</td>
                        <td>{{crime_type_and_sentence}}</td>
                    </tr>
                    {{/each}}
                {{else}}
                    <tr>
                        <td colspan="3" class="no-record">
                            <div class="no-record-text">لا حكم عليه</div>
                        </td>
                    </tr>
                {{/if}}
            </tbody>
        </table>
        
        <div class="issue-info">
            <span>في {{issue_location}} بتاريخ {{issue_date}}</span>
        </div>
    </div>

    <!-- Footer -->
    <div class="document-footer">
        <div class="stamps-area">
            <div class="revenue-stamps">
                <!-- Revenue stamps will be placed here -->
            </div>
            <div class="official-stamp">
                <!-- Official circular stamp -->
                <div class="stamp-circle">
                    <div class="stamp-text">{{issue_date}}</div>
                </div>
            </div>
        </div>
        
        <div class="signature-block">
            <div class="signature-name">{{office_head}}</div>
            <div class="signature-title">رئيس المكتب</div>
            <div class="signature-line-long"></div>
        </div>
        
        <div class="document-meta">
            <div class="page-number">صفحة ١/١</div>
            <div class="doc-number">NO. {{document_number}}</div>
        </div>
    </div>

    <!-- Watermark -->
    <div class="watermark">
        <div class="flag-watermark">
            <!-- Lebanese flag watermark -->
        </div>
    </div>
</div>
HTML;
    }

    private function getCriminalRecordCSS(): string
    {
        return <<<'CSS'
.criminal-record-document {
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    padding: 20mm;
    background: white;
    position: relative;
    font-family: 'Arial', 'Tahoma', sans-serif;
    direction: rtl;
    text-align: right;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* Header */
.document-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #1e40af;
}

.header-logo {
    flex-shrink: 0;
}

.logo-image {
    width: 200px;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    display: block;
}

.logo-placeholder {
    width: 180px;
    height: 180px;
    background: #f1f5f9;
    border: 2px dashed #cbd5e1;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-placeholder-text {
    color: #94a3b8;
    font-size: 14px;
    font-weight: 500;
}

.header-text {
    flex: 1;
    text-align: right;
    margin-right: 20px;
}

.org-name {
    font-size: 16px;
    font-weight: bold;
    color: #1e40af;
    margin-bottom: 5px;
}

.org-sub {
    font-size: 14px;
    color: #334155;
    margin-bottom: 3px;
}

/* Document Title */
.document-title {
    text-align: center;
    margin: 30px 0;
}

.title-main {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 10px;
}

.title-sub {
    font-size: 18px;
    font-weight: 600;
    text-decoration: underline;
    color: #1e40af;
}

/* Reference Number */
.reference-number {
    margin: 20px 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-start;
    gap: 8px;
    text-align: left;
    direction: ltr;
}

.ref-box {
    width: 30px;
    height: 30px;
    background: #fbbf24;
    display: block;
    flex-shrink: 0;
}

.ref-label {
    font-weight: 600;
}

.ref-value {
    font-weight: bold;
    color: #1e40af;
}

/* Personal Information */
.personal-info-section {
    margin: 30px 0;
}

.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.info-table tr {
    border-bottom: 1px solid #e2e8f0;
}

.label-cell {
    width: 30%;
    padding: 10px;
    font-weight: 600;
    color: #475569;
    vertical-align: top;
}

.value-cell {
    width: 70%;
    padding: 10px;
    font-weight: bold;
    color: #1a202c;
}

.request-info {
    margin: 15px 0;
    padding: 10px;
    text-align: center;
    font-size: 14px;
    color: #64748b;
}

.officer-signature {
    margin-top: 20px;
    text-align: left;
}

.signature-line {
    width: 200px;
    height: 2px;
    background: #1a202c;
    margin-top: 5px;
}

/* Criminal Records Section */
.criminal-records-section {
    margin: 40px 0;
}

.section-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 20px;
    text-align: center;
    padding: 10px;
    background: #f1f5f9;
    border-radius: 8px;
}

.records-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    min-height: 200px;
}

.records-table thead {
    background: #1e40af;
    color: white;
}

.records-table th {
    padding: 12px;
    text-align: center;
    font-weight: 600;
    border: 1px solid #1e3a8a;
}

.records-table td {
    padding: 15px;
    border: 1px solid #e2e8f0;
}

.no-record {
    text-align: center;
    position: relative;
    height: 150px;
}

.no-record-text {
    font-size: 24px;
    font-weight: bold;
    color: #1e40af;
    transform: rotate(-15deg);
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-15deg);
    letter-spacing: 3px;
}

.issue-info {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
    color: #64748b;
}

/* Footer */
.document-footer {
    margin-top: 60px;
    position: relative;
}

.stamps-area {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.revenue-stamps {
    display: flex;
    gap: 10px;
}

.stamp-circle {
    width: 80px;
    height: 80px;
    border: 3px solid #1e40af;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(30, 64, 175, 0.1);
}

.stamp-text {
    font-size: 10px;
    text-align: center;
    color: #1e40af;
    font-weight: bold;
}

.signature-block {
    text-align: center;
    margin: 30px 0;
}

.signature-name {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 5px;
}

.signature-title {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 10px;
}

.signature-line-long {
    width: 300px;
    height: 2px;
    background: #1a202c;
    margin: 0 auto;
}

.document-meta {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
    font-size: 12px;
    color: #64748b;
}

/* Watermark */
.watermark {
    position: absolute;
    bottom: 100px;
    left: 50%;
    transform: translateX(-50%);
    opacity: 0.1;
    z-index: -1;
}

.flag-watermark {
    width: 200px;
    height: 300px;
    background: linear-gradient(to bottom, #ed1c24 33%, #ffffff 33%, #ffffff 66%, #ed1c24 66%);
    position: relative;
}

.flag-watermark::before {
    content: '☰';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 80px;
    color: #228B22;
}

@media print {
    .criminal-record-document {
        box-shadow: none;
        margin: 0;
        padding: 15mm;
    }
}
CSS;
    }

    private function getBirthCertificateHTML(): string
    {
        return <<<'HTML'
<div class="birth-certificate-document">
    <!-- Header -->
    <div class="document-header">
        <div class="header-logo">
            {{#if logo_image}}
                <img src="{{logo_image}}" alt="وزارة الداخلية والبلديات" class="logo-image">
            {{else}}
                <div class="logo-placeholder">
                    <div class="logo-placeholder-text">Logo</div>
                </div>
            {{/if}}
            <div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>
        </div>
        <div class="header-text">
            <div class="org-name">الجمهورية اللبنانية</div>
            <div class="org-sub">وزارة الداخلية والبلديات</div>
        </div>
    </div>

    <!-- Document Title -->
    <div class="document-title">
        <h1>وثيقة ولادة</h1>
    </div>

    <!-- Main Table -->
    <table class="birth-certificate-table">
        <tbody>
            <!-- Row 1: Field 1 (Name of Newborn) -->
            <tr>
                <td class="field-number">1</td>
                <td class="field-label">اسم المولود</td>
                <td class="field-value" colspan="2">{{newborn_name}}</td>
            </tr>

            <!-- Row 2: Field 2 (Place of Birth) -->
            <tr>
                <td class="field-number">2</td>
                <td class="field-label">محل الولادة</td>
                <td class="field-sub-label">أ. قضاء:</td>
                <td class="field-value">{{district}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. قرية:</td>
                <td class="field-value">{{place_of_birth}}</td>
            </tr>

            <!-- Row 3: Field 3 (Date of Birth) -->
            <tr>
                <td class="field-number">3</td>
                <td class="field-label">تاريخ الولادة</td>
                <td class="field-sub-label">أ. الساعة:</td>
                <td class="field-value">{{birth_hour}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. اليوم:</td>
                <td class="field-value">{{birth_day}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. الشهر:</td>
                <td class="field-value">{{birth_month}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. السنة:</td>
                <td class="field-value">{{birth_year}}</td>
            </tr>

            <!-- Row 4: Field 4 (Gender) -->
            <tr>
                <td class="field-number">4</td>
                <td class="field-label">الجنس:</td>
                <td class="field-option">
                    <span class="option {{#if is_male}}checked{{/if}}">أ. ذكر</span>
                </td>
                <td class="field-option">
                    <span class="option {{#if is_female}}checked{{/if}}">ب. أنثى</span>
                </td>
            </tr>

            <!-- Row 5: Field 5 (Birth Certificate) -->
            <tr>
                <td class="field-number">5</td>
                <td class="field-label">شهادة المولد</td>
                <td class="field-sub-label">أ. من:</td>
                <td class="field-value">{{birth_certificate_from}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. صحة:</td>
                <td class="field-value">{{birth_certificate_health}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. التاريخ:</td>
                <td class="field-value">{{birth_certificate_date}}</td>
            </tr>

            <!-- Row 6: Field 6 (Organizer) -->
            <tr>
                <td class="field-number">6</td>
                <td class="field-label">المنظم:</td>
                <td class="field-sub-label">أ. اسمه وشهرته:</td>
                <td class="field-value">{{organizer_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. عنوانه:</td>
                <td class="field-value">{{organizer_address}}</td>
            </tr>

            <!-- Row 7: Field 7 (Supervisor) -->
            <tr>
                <td class="field-number">7</td>
                <td class="field-label">الرقيب:</td>
                <td class="field-sub-label">أ. اسمه وشهرته:</td>
                <td class="field-value">{{supervisor_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. عنوانه:</td>
                <td class="field-value">{{supervisor_address}}</td>
            </tr>

            <!-- Row 8: Field 8 (Mother) -->
            <tr>
                <td class="field-number">8</td>
                <td class="field-label">الوالدة:</td>
                <td class="field-sub-label">أ. اسمها وشهرتها:</td>
                <td class="field-value">{{mother_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. تاريخ ولادتها:</td>
                <td class="field-value">{{mother_birth_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. محل سكنها:</td>
                <td class="field-value">{{mother_residence}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. مذهبها:</td>
                <td class="field-value">{{mother_sect}}</td>
            </tr>

            <!-- Row 9: Field 9 (Father) -->
            <tr>
                <td class="field-number">9</td>
                <td class="field-label">الوالد:</td>
                <td class="field-sub-label">أ. اسمه و شهرته:</td>
                <td class="field-value">{{father_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. تاريخ ولادته:</td>
                <td class="field-value">{{father_birth_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. محل سكنه:</td>
                <td class="field-value">{{father_residence}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. مذهبه:</td>
                <td class="field-value">{{father_sect}}</td>
            </tr>

            <!-- Row 10: Field 10 (Register Type) -->
            <tr>
                <td class="field-number">10</td>
                <td class="field-label">نوع السجل:</td>
                <td class="field-sub-label">أ. الرقم:</td>
                <td class="field-value">{{register_number}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. نوع السجل:</td>
                <td class="field-value">{{register_type}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. تاريخ التسجيل:</td>
                <td class="field-value">{{registration_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. الامضاء:</td>
                <td class="field-value">{{register_signature}}</td>
            </tr>

            <!-- Row 11: Field 11 (First Witness) -->
            <tr>
                <td class="field-number">11</td>
                <td class="field-label">الشاهد الأول:</td>
                <td class="field-sub-label">أ. اسمه وشهرته:</td>
                <td class="field-value">{{witness1_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. عنوانه:</td>
                <td class="field-value">{{witness1_address}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. تاريخ ولادته:</td>
                <td class="field-value">{{witness1_birth_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. الامضاء:</td>
                <td class="field-value">{{witness1_signature}}</td>
            </tr>

            <!-- Row 12: Field 12 (Second Witness) -->
            <tr>
                <td class="field-number">12</td>
                <td class="field-label">الشاهد الثاني:</td>
                <td class="field-sub-label">أ. اسمه وشهرته:</td>
                <td class="field-value">{{witness2_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. عنوانه:</td>
                <td class="field-value">{{witness2_address}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. تاريخ ولادته:</td>
                <td class="field-value">{{witness2_birth_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. الامضاء:</td>
                <td class="field-value">{{witness2_signature}}</td>
            </tr>

            <!-- Row 13: Field 13 (Mukhtar) -->
            <tr>
                <td class="field-number">13</td>
                <td class="field-label">المختار:</td>
                <td class="field-sub-label">أ. اسمه و شهرته:</td>
                <td class="field-value">{{mukhtar_name}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. قضاء:</td>
                <td class="field-value">{{mukhtar_district}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. التاريخ:</td>
                <td class="field-value">{{mukhtar_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">د. الامضاء والخاتم:</td>
                <td class="field-value">{{mukhtar_signature}}</td>
            </tr>

            <!-- Row 14: Field 14 (Submission) -->
            <tr>
                <td class="field-number">14</td>
                <td class="field-label">قدمت هذه الوثيقة إلى قلم نفوس</td>
                <td class="field-sub-label">اليوم:</td>
                <td class="field-value">{{submission_day}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">شهر:</td>
                <td class="field-value">{{submission_month}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">سنة:</td>
                <td class="field-value">{{submission_year}}</td>
            </tr>

            <!-- Row 15: Field 15 (Incoming Register) -->
            <tr>
                <td class="field-number">15</td>
                <td class="field-label">سجل الوارد:</td>
                <td class="field-sub-label">أ. الرقم:</td>
                <td class="field-value">{{incoming_register_number}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. التاريخ:</td>
                <td class="field-value">{{incoming_register_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. امضاء مأمور النفوس:</td>
                <td class="field-value">{{incoming_register_signature}}</td>
            </tr>

            <!-- Row 16: Field 16 (Execution) -->
            <tr>
                <td class="field-number">16</td>
                <td class="field-label">التنفيذ:</td>
                <td class="field-sub-label">أ. الرقم:</td>
                <td class="field-value">{{execution_number}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ب. التاريخ:</td>
                <td class="field-value">{{execution_date}}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td class="field-sub-label">ج. امضاء مأمور النفوس:</td>
                <td class="field-value">{{execution_signature}}</td>
            </tr>
        </tbody>
    </table>

    <!-- ID Card Section (Left Column) -->
    <div class="id-card-section">
        <div class="id-card-title">رقم تذكرة الهوية الشامل</div>
        <div class="id-card-fields">
            <div class="id-field">
                <span class="id-label">مراقبة:</span>
                <span class="id-value">{{id_supervision}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">سنة:</span>
                <span class="id-value">{{id_year}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">شهر:</span>
                <span class="id-value">{{id_month}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">قضاء:</span>
                <span class="id-value">{{id_district}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">ب. نوع السجل والمذاهب:</span>
                <span class="id-value">{{id_register_type}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">اليوم:</span>
                <span class="id-value">{{id_day}}</span>
            </div>
            <div class="id-field">
                <span class="id-label">ج. امضاء مأمور النفوس:</span>
                <span class="id-value">{{id_officer_signature}}</span>
            </div>
        </div>
    </div>
</div>
HTML;
    }

    private function getBirthCertificateCSS(): string
    {
        return <<<'CSS'
.birth-certificate-document {
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    padding: 15mm;
    background: white;
    position: relative;
    font-family: 'Arial', 'Tahoma', sans-serif;
    direction: rtl;
    text-align: right;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* Header */
.document-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #1e40af;
}

.header-text {
    flex: 1;
    text-align: right;
}

.org-name {
    font-size: 16px;
    font-weight: bold;
    color: #1e40af;
    margin-bottom: 3px;
}

.org-sub {
    font-size: 13px;
    color: #334155;
    margin-bottom: 2px;
}

.header-logo {
    flex-shrink: 0;
    margin-right: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.logo-image {
    width: 200px;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    display: block;
}

.logo-placeholder {
    width: 100px;
    height: 100px;
    background: #f1f5f9;
    border: 2px dashed #cbd5e1;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-placeholder-text {
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
}

.logo-sub-text {
    margin-top: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #1e40af;
    text-align: center;
}

/* Document Title */
.document-title {
    text-align: center;
    margin: 20px 0;
}

.document-title h1 {
    font-size: 28px;
    font-weight: bold;
    color: #1e40af;
    margin: 0;
    text-decoration: underline;
}

/* Main Table */
.birth-certificate-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    border: 1px solid #1a202c;
}

.birth-certificate-table td {
    border: 1px solid #1a202c;
    padding: 8px 10px;
    vertical-align: top;
    font-size: 13px;
}

.field-number {
    width: 30px;
    text-align: center;
    font-weight: bold;
    background: #f1f5f9;
    color: #1e40af;
    font-size: 14px;
}

.field-label {
    width: 150px;
    font-weight: 600;
    color: #1e40af;
    background: #f8fafc;
}

.field-sub-label {
    width: 120px;
    font-weight: 500;
    color: #475569;
    background: #fafbfc;
}

.field-value {
    min-height: 25px;
    color: #1a202c;
    background: white;
}

.field-option {
    text-align: center;
}

.option {
    display: inline-block;
    padding: 4px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    background: white;
    font-size: 12px;
    margin: 0 5px;
}

.option.checked {
    border-color: #1e40af;
    background: #eff6ff;
    color: #1e40af;
    font-weight: 600;
}

/* ID Card Section */
.id-card-section {
    position: absolute;
    left: 15mm;
    top: 80mm;
    width: 50mm;
    border: 1px solid #1a202c;
    padding: 10px;
    background: #fafbfc;
}

.id-card-title {
    font-weight: bold;
    font-size: 12px;
    color: #1e40af;
    margin-bottom: 10px;
    text-align: center;
    border-bottom: 1px solid #cbd5e1;
    padding-bottom: 5px;
}

.id-card-fields {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.id-field {
    display: flex;
    flex-direction: column;
    font-size: 11px;
}

.id-label {
    font-weight: 600;
    color: #475569;
    margin-bottom: 3px;
    font-size: 10px;
}

.id-value {
    min-height: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 3px;
    padding: 4px;
    background: white;
    color: #1a202c;
}

@media print {
    .birth-certificate-document {
        box-shadow: none;
        margin: 0;
        padding: 10mm;
    }
    
    .id-card-section {
        left: 10mm;
        top: 70mm;
    }
}
CSS;
    }

    private function getFamilyRegistrationHTML(): string
    {
        return <<<'HTML'
<div class="family-registration-document">
    <!-- Header -->
    <div class="document-header">
        <div class="header-text">
            <div class="org-name">الجمهورية اللبنانية</div>
            <div class="org-sub">وزارة الداخلية والبلديات</div>
            <div class="org-sub">المديرية العامة للأحوال الشخصية</div>
        </div>
        <div class="header-logo">
            {{#if logo_image}}
                <img src="{{logo_image}}" alt="وزارة الداخلية والبلديات" class="logo-image">
            {{else}}
                <div class="logo-placeholder">
                    <div class="logo-placeholder-text">Logo</div>
                </div>
            {{/if}}
            <div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>
        </div>
    </div>

    <!-- Document Title -->
    <div class="document-title">
        <h1>بيان قيد عائلي</h1>
        <div class="document-subtitle">عن سجلات المقيمين الإحصاء {{census_year}}</div>
    </div>

    <!-- Registration Info -->
    <div class="registration-info">
        <div class="reg-field">
            <span class="reg-label">القضاء:</span>
            <span class="reg-value">{{district}}</span>
        </div>
        <div class="reg-field">
            <span class="reg-label">محل ورقم القيد:</span>
            <span class="reg-value">{{registration_place}} - {{registration_number}}</span>
        </div>
    </div>

    <!-- Main Family Members Table -->
    <table class="family-members-table">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الإسم والشهرة</th>
                <th>إسم الأب</th>
                <th>إسم الأم وشهرتها</th>
                <th>محل الولادة</th>
                <th>تاريخ الولادة</th>
                <th>المذهب</th>
                <th>الوضع العائلي</th>
                <th>الجنس</th>
            </tr>
        </thead>
        <tbody>
            {{#each family_members}}
            <tr>
                <td>{{number}}</td>
                <td>{{name_and_surname}}</td>
                <td>{{father_name}}</td>
                <td>{{mother_name}}</td>
                <td>{{place_of_birth}}</td>
                <td>{{date_of_birth}}</td>
                <td>{{sect}}</td>
                <td>{{marital_status}}</td>
                <td>{{gender}}</td>
            </tr>
            {{/each}}
        </tbody>
    </table>

    <!-- Footer -->
    <div class="document-footer">
        <div class="page-info">
            <span>صفحة {{page_number}} من {{total_pages}}</span>
        </div>
        
        <div class="issuance-statement">
            <p>أعطي بيان القيد بناءً لطلب صاحب العلاقة الذي اطلع عليه عند الاستلام.</p>
        </div>

        <!-- Applicant Information -->
        <table class="applicant-table">
            <tr>
                <td class="app-label">مقدم الطلب</td>
                <td class="app-label">الإسم</td>
                <td class="app-value">{{applicant_name}}</td>
                <td class="app-label">الرقم</td>
                <td class="app-value">{{applicant_id_number}}</td>
            </tr>
            <tr>
                <td></td>
                <td class="app-label">الشهرة</td>
                <td class="app-value">{{applicant_surname}}</td>
                <td class="app-label">محل ورقم القيد</td>
                <td class="app-value">{{registration_place}} - {{registration_number}}</td>
            </tr>
            <tr>
                <td class="app-label">المعرف عنه</td>
                <td class="app-label">رقم بطاقة الهوية</td>
                <td class="app-value">{{applicant_id_number}}</td>
                <td class="app-label">التاريخ</td>
                <td class="app-value">{{issue_date}}</td>
            </tr>
        </table>

        <div class="issuing-authority">
            <p>اعطيت هذه الوثيقة على مسؤولية قلم نفوس</p>
        </div>
    </div>
</div>
HTML;
    }

    private function getFamilyRegistrationCSS(): string
    {
        return <<<'CSS'
.family-registration-document {
    width: 100%;
    max-width: 400mm;
    min-height: 210mm;
    margin: 0 auto;
    padding: 10mm;
    background: white;
    position: relative;
    font-family: 'Arial', 'Tahoma', sans-serif;
    direction: rtl;
    text-align: right;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* Header */
.document-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #1e40af;
}

.header-text {
    flex: 1;
    text-align: right;
}

.org-name {
    font-size: 16px;
    font-weight: bold;
    color: #1e40af;
    margin-bottom: 3px;
}

.org-sub {
    font-size: 13px;
    color: #334155;
    margin-bottom: 2px;
}

.header-logo {
    flex-shrink: 0;
    margin-left: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.logo-image {
    width: 200px;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    display: block;
}

.logo-placeholder {
    width: 100px;
    height: 100px;
    background: #f1f5f9;
    border: 2px dashed #cbd5e1;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-placeholder-text {
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
}

.logo-sub-text {
    margin-top: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #1e40af;
    text-align: center;
}

/* Document Title */
.document-title {
    text-align: center;
    margin: 20px 0;
}

.document-title h1 {
    font-size: 28px;
    font-weight: bold;
    color: #1e40af;
    margin: 0 0 10px 0;
    text-decoration: underline;
}

.document-subtitle {
    font-size: 16px;
    color: #475569;
    font-weight: 600;
}

/* Registration Info */
.registration-info {
    display: flex;
    gap: 30px;
    margin: 20px 0;
    padding: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
}

.reg-field {
    display: flex;
    align-items: center;
    gap: 10px;
}

.reg-label {
    font-weight: 600;
    color: #475569;
}

.reg-value {
    font-weight: bold;
    color: #1e40af;
}

/* Family Members Table */
.family-members-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    border: 2px solid #1a202c;
    font-size: 12px;
    table-layout: auto;
}

.family-members-table thead {
    background: #1e40af;
    color: white;
}

.family-members-table th {
    padding: 10px 8px;
    border: 1px solid #1a202c;
    text-align: center;
    font-weight: 600;
    font-size: 12px;
    white-space: nowrap;
}

.family-members-table td {
    padding: 8px 6px;
    border: 1px solid #1a202c;
    text-align: center;
    vertical-align: middle;
    background: white;
    font-size: 11px;
}

.family-members-table tbody tr:nth-child(even) {
    background: #f8fafc;
}

/* Footer */
.document-footer {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e2e8f0;
}

.page-info {
    text-align: center;
    margin-bottom: 15px;
    font-weight: 600;
    color: #475569;
}

.issuance-statement {
    margin: 15px 0;
    padding: 10px;
    text-align: center;
    font-size: 13px;
    color: #334155;
    background: #f8fafc;
    border-radius: 6px;
}

.issuance-statement p {
    margin: 0;
}

/* Applicant Table */
.applicant-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    border: 1px solid #1a202c;
}

.applicant-table td {
    padding: 8px 10px;
    border: 1px solid #1a202c;
    font-size: 12px;
}

.app-label {
    background: #f1f5f9;
    font-weight: 600;
    color: #1e40af;
    text-align: right;
    width: 120px;
}

.app-value {
    background: white;
    color: #1a202c;
    text-align: right;
}

.issuing-authority {
    margin-top: 20px;
    text-align: center;
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
}

.issuing-authority p {
    margin: 0;
}

@media print {
    .family-registration-document {
        box-shadow: none;
        margin: 0;
        padding: 10mm;
    }
}
CSS;
    }
}

