<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LabSetupItem;

/**
 * Seeds starter data for the Investigation → Setup dictionary tables.
 * Idempotent — uses firstOrCreate on the natural name/code keys.
 */
class LabSetupSeeder extends Seeder
{
    /** seed($table, $rows, $key) helper */
    private function seedDict(string $table, array $rows, string $key = 'name'): void
    {
        $model = (new LabSetupItem())->setTable($table);

        foreach ($rows as $row) {
            $model->newQuery()->firstOrCreate([$key => $row[$key]], $row);
        }
    }

    public function run(): void
    {
        $this->seedDict('test_departments', [
            ['name' => 'Hematology', 'display_order' => 1, 'active' => true],
            ['name' => 'Biochemistry', 'display_order' => 2, 'active' => true],
            ['name' => 'Microbiology', 'display_order' => 3, 'active' => true],
            ['name' => 'Serology', 'display_order' => 4, 'active' => true],
            ['name' => 'Immunology', 'display_order' => 5, 'active' => true],
            ['name' => 'Histopathology', 'display_order' => 6, 'active' => true],
        ]);

        $this->seedDict('allergy_groups', [
            ['name' => 'Food Allergies', 'description' => 'Reactions to food items', 'display_order' => 1, 'active' => true],
            ['name' => 'Drug Allergies', 'description' => 'Reactions to medication', 'display_order' => 2, 'active' => true],
            ['name' => 'Environmental', 'description' => 'Pollen, dust, mold', 'display_order' => 3, 'active' => true],
        ]);

        $this->seedDict('allergies', [
            ['name' => 'Penicillin', 'allergy_group_id' => null, 'description' => 'Beta-lactam antibiotic allergy', 'display_order' => 1, 'active' => true],
            ['name' => 'Peanuts', 'allergy_group_id' => null, 'description' => 'Anaphylactic risk', 'display_order' => 2, 'active' => true],
            ['name' => 'Dust Mites', 'allergy_group_id' => null, 'description' => 'Respiratory symptoms', 'display_order' => 3, 'active' => true],
        ]);

        $this->seedDict('antibiotic_groups', [
            ['name' => 'Penicillins', 'description' => '', 'active' => true],
            ['name' => 'Cephalosporins', 'description' => '', 'active' => true],
            ['name' => 'Aminoglycosides', 'description' => '', 'active' => true],
            ['name' => 'Fluoroquinolones', 'description' => '', 'active' => true],
            ['name' => 'Macrolides', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('antibiotics', [
            ['name' => 'Amoxicillin', 'antibiotic_group_id' => null, 'description' => '', 'active' => true],
            ['name' => 'Ceftriaxone', 'antibiotic_group_id' => null, 'description' => '', 'active' => true],
            ['name' => 'Gentamicin', 'antibiotic_group_id' => null, 'description' => '', 'active' => true],
            ['name' => 'Ciprofloxacin', 'antibiotic_group_id' => null, 'description' => '', 'active' => true],
            ['name' => 'Azithromycin', 'antibiotic_group_id' => null, 'description' => '', 'active' => true],
        ]);

        $this->seedDict('analyte_codes', [
            ['analyte_code' => 'HB', 'alias_name' => 'Haemoglobin', 'description' => '', 'active' => true],
            ['analyte_code' => 'TLC', 'alias_name' => 'Total Leucocyte Count', 'description' => '', 'active' => true],
            ['analyte_code' => 'GLU', 'alias_name' => 'Glucose', 'description' => '', 'active' => true],
            ['analyte_code' => 'UREA', 'alias_name' => 'Blood Urea', 'description' => '', 'active' => true],
            ['analyte_code' => 'CRP', 'alias_name' => 'C-Reactive Protein', 'description' => '', 'active' => true],
        ], 'analyte_code');

        $this->seedDict('analyzers', [
            ['name' => 'Sysmex XN-1000', 'code' => 'SX1000', 'model' => 'XN-1000', 'interface_type' => 'socket', 'active' => true],
            ['name' => 'Roche Cobas c311', 'code' => 'RC311', 'model' => 'cobas c 311', 'interface_type' => 'socket', 'active' => true],
            ['name' => 'URIT-3300', 'code' => 'UR3300', 'model' => 'URIT-3300', 'interface_type' => 'file', 'active' => true],
        ]);

        $this->seedDict('reagents', [
            ['name' => 'Glucose HK Reagent', 'code' => 'GLU-HK', 'description' => '', 'active' => true],
            ['name' => 'Urea Reagent', 'code' => 'UREA-R', 'description' => '', 'active' => true],
            ['name' => 'CRP Latex', 'code' => 'CRP-L', 'description' => '', 'active' => true],
            ['name' => 'Diluent', 'code' => 'DIL', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('categories', [
            ['name' => 'Routine', 'description' => '', 'display_order' => 1, 'active' => true],
            ['name' => 'Special', 'description' => '', 'display_order' => 2, 'active' => true],
            ['name' => 'Emergency / STAT', 'description' => '', 'display_order' => 3, 'active' => true],
        ]);

        $this->seedDict('comments', [
            ['name' => 'Haemolysed sample', 'content' => 'Sample was haemolysed; results may be affected.', 'active' => true],
            ['name' => 'Lipemic sample', 'content' => 'Sample was lipemic; results may be affected.', 'active' => true],
            ['name' => 'Re-test advised', 'content' => 'Clinically correlate; repeat test advised.', 'active' => true],
        ]);

        $this->seedDict('containers', [
            ['name' => 'Vacutainer EDTA', 'description' => 'Lavender top', 'active' => true],
            ['name' => 'Vacutainer Plain', 'description' => 'Red top', 'active' => true],
            ['name' => 'Vacutainer Sodium Citrate', 'description' => 'Blue top', 'active' => true],
            ['name' => 'Sterile Container', 'description' => 'For urine / stool', 'active' => true],
        ]);

        $this->seedDict('specimens', [
            ['name' => 'EDTA Blood', 'description' => '', 'active' => true],
            ['name' => 'Serum', 'description' => '', 'active' => true],
            ['name' => 'Plasma', 'description' => '', 'active' => true],
            ['name' => 'Urine', 'description' => '', 'active' => true],
            ['name' => 'Stool', 'description' => '', 'active' => true],
            ['name' => 'CSF', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('methods', [
            ['name' => 'Automated Hematology Analyzer', 'description' => '', 'active' => true],
            ['name' => 'GOD-POD End Point', 'description' => '', 'active' => true],
            ['name' => 'Immunoturbidimetric', 'description' => '', 'active' => true],
            ['name' => 'Microscopy', 'description' => '', 'active' => true],
            ['name' => 'Culture & Sensitivity', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('units', [
            ['name' => 'Gram per Decilitre', 'abbreviation' => 'gm/dl', 'active' => true],
            ['name' => 'Milligram per Decilitre', 'abbreviation' => 'mg/dl', 'active' => true],
            ['name' => 'Cells per Cumm', 'abbreviation' => '/cumm', 'active' => true],
            ['name' => 'Percent', 'abbreviation' => '%', 'active' => true],
            ['name' => 'Million per Cumm', 'abbreviation' => 'mill/cumm', 'active' => true],
            ['name' => 'Femtolitre', 'abbreviation' => 'fl', 'active' => true],
            ['name' => 'International Units per Millilitre', 'abbreviation' => 'IU/ml', 'active' => true],
        ]);

        $this->seedDict('tats', [
            ['name' => 'STAT', 'min_minutes' => 30, 'max_minutes' => 60, 'active' => true],
            ['name' => 'Routine', 'min_minutes' => 120, 'max_minutes' => 240, 'active' => true],
            ['name' => 'Culture', 'min_minutes' => 2880, 'max_minutes' => 7200, 'active' => true],
        ]);

        $this->seedDict('remarks', [
            ['name' => 'Patient fasting required', 'content' => 'Patient should fast for 8-12 hours before collection.', 'active' => true],
            ['name' => 'Bedside collection', 'content' => 'Collect at bedside for in-patients.', 'active' => true],
        ]);

        $this->seedDict('end_notes', [
            ['name' => 'Standard Endnote', 'content' => 'This report has been generated electronically and is valid without a signature.', 'active' => true],
        ]);

        $this->seedDict('finding_titles', [
            ['name' => 'PERIPHERAL BLOOD SMEAR EXAMINATION', 'content' => '', 'active' => true],
            ['name' => 'URINE ROUTINE EXAMINATION', 'content' => '', 'active' => true],
        ]);

        $this->seedDict('master_departments', [
            ['name' => 'PATHOLOGY', 'code' => 'PATHO', 'description' => '', 'active' => true],
            ['name' => 'RADIOLOGY', 'code' => 'RADIO', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('dynamic_stickers', [
            ['name' => 'Default Barcode Sticker', 'template_content' => '{{LAB_NO}} {{PATIENT_NAME}} {{AGE}}/{{GENDER}} {{BILL_DATE}}', 'active' => true],
        ]);

        $this->seedDict('employees', [
            ['name' => 'Lab Technician', 'code' => 'EMP001', 'designation' => 'Medical Lab Technician', 'phone' => '', 'active' => true],
            ['name' => 'Lab Supervisor', 'code' => 'EMP002', 'designation' => 'Supervisor', 'phone' => '', 'active' => true],
        ]);

        $this->seedDict('report_footers', [
            ['name' => 'Standard Footer', 'content' => 'Results should be interpreted in the clinical context of the patient.', 'active' => true],
        ]);

        $this->seedDict('report_formats', [
            ['name' => 'A4 Standard', 'template_name' => 'a4-standard', 'active' => true],
            ['name' => 'A5 Compact', 'template_name' => 'a5-compact', 'active' => true],
        ]);

        $this->seedDict('report_configs', [
            ['name' => 'Default Investigation Report', 'content' => '', 'active' => true],
        ]);

        $this->seedDict('lab_templates', [
            ['name' => 'CBC Template', 'template_content' => 'HAEMOGLOBIN: {{HB}} gm/dl', 'active' => true],
        ]);

        $this->seedDict('organisms', [
            ['name' => 'Escherichia coli', 'description' => '', 'active' => true],
            ['name' => 'Staphylococcus aureus', 'description' => '', 'active' => true],
            ['name' => 'Pseudomonas aeruginosa', 'description' => '', 'active' => true],
            ['name' => 'Klebsiella pneumoniae', 'description' => '', 'active' => true],
        ]);

        $this->seedDict('picklist_results', [
            ['name' => 'Positive', 'test_id' => null, 'display_order' => 1, 'active' => true],
            ['name' => 'Negative', 'test_id' => null, 'display_order' => 2, 'active' => true],
            ['name' => 'Reactive', 'test_id' => null, 'display_order' => 3, 'active' => true],
            ['name' => 'Non-Reactive', 'test_id' => null, 'display_order' => 4, 'active' => true],
        ]);

        $this->seedDict('quality_control_masters', [
            ['name' => 'Normal Control Level 1', 'analyzer_id' => null, 'level' => 'L1', 'active' => true],
            ['name' => 'Abnormal Control Level 2', 'analyzer_id' => null, 'level' => 'L2', 'active' => true],
        ]);

        // Analyzer mapping + reagent mapping + analyzer config sample rows
        $analyzerId = (new LabSetupItem())->setTable('analyzers')->newQuery()->where('name', 'Sysmex XN-1000')->value('id');
        $testId = (new LabSetupItem())->setTable('tests')->newQuery()->where('name', 'like', '%COMPLETE BLOOD%')->value('id');
        $reagentId = (new LabSetupItem())->setTable('reagents')->newQuery()->where('code', 'GLU-HK')->value('id');

        if ($analyzerId && $testId) {
            (new LabSetupItem())->setTable('analyzer_mappings')->newQuery()->firstOrCreate(
                ['analyzer_id' => $analyzerId, 'test_id' => $testId],
                ['active' => true]
            );
        }

        if ($analyzerId && $reagentId) {
            (new LabSetupItem())->setTable('reagent_mappings')->newQuery()->firstOrCreate(
                ['reagent_id' => $reagentId, 'analyzer_id' => $analyzerId],
                ['active' => true]
            );
        }

        if ($analyzerId) {
            (new LabSetupItem())->setTable('analyzer_configs')->newQuery()->firstOrCreate(
                ['analyzer_id' => $analyzerId, 'config_key' => 'HOST'],
                ['config_value' => '192.168.1.50', 'active' => true]
            );
        }
    }
}
