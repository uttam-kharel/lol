<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LabSetupItem;

/**
 * Ports the classic LIS dictionary lists from the reference lab project
 * (/home/thesicnkess/Desktop/lab → ContainersSeeder, SpecimensSeeder,
 * MethodsSeeder, UomSeeder, OrganismsSeeder, AntibioticsSeeder,
 * CommentsSeeder, EndNotesSeeder, CategoriesSeeder, AnalyzerSeeder)
 * into this app's existing setup tables (the ones LabSetupRegistry manages).
 *
 * Idempotent — keyed on name per table, safe to re-run.
 */
class LabDictionariesSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTable('containers', [
            '24 HRS URINE', 'EDTA Container', 'Serum Container', 'Gel Container',
            'Plain Container', 'Sodium Fluoride', 'Heparin', 'Sodium Citrate',
            'Sterile Universal Container', 'Stool Container', 'Urine Container', 'Sputum Container',
        ]);

        $this->seedTable('specimens', [
            'Whole Blood', 'Citrated Plasma', 'Serum', 'Plasma', 'Urine',
            'Stool', 'Sputum', 'CSF', 'Pleural Fluid', 'Ascitic Fluid',
            'Synovial Fluid', 'Semen', 'Swab', 'Tissue', 'Hair',
        ]);

        $this->seedTable('methods', [
            'Immuno Blot', 'Lipase Glycerol Kinase', 'Uricase Method', 'HPLC',
            'Y Glutamyl-p- Nitroanilide Method', 'Cholesterol Oxidase Peroxidase',
            'Arsenazo III', 'UREASE/GLDH', 'Chemiluminescence', 'CLIA (ARCHITECT i1000SR)',
            'Bromcresol Green (BCG)', 'Blood Cell Counter', 'ELISA', 'Direct ISE',
            'ENZYMATIC METHOD', 'IMMUNO CHROMATOGRAPHY METHOD', 'Glucose Oxidase Peroxidase Method',
            'IFA METHOD', 'Ferrozine Method', 'Calculated Method', 'Biuret / End Point Method',
            'Electrical Impedance', 'SPECTROPHOTOMETRY', 'FLOW CYTOMETRY',
        ]);

        $this->seedTable('units', [
            'mIU/mL', 'mg/kg/day', 'mL/sec/m²', 'min:sec', 'g/dl', 'p mol/L',
            'IU/L', 'IU/ml', 'mg/dl', 'U/ml', 'mEq/l', 'second', '/cumm',
            'Minutes', 'mm/1st Hr', 'mm/Hr', 'g/L', 'ng/ml', 'µg/dl', 'pg/dl',
            'ng/dl', 'µIU/ml', '%', 'nmol/L', 'gm/dl', 'cells/cumm', 'ratio',
        ], 'abbreviation');

        $this->seedTable('organisms', [
            'Escherichia coli', 'Saccharomyces cerevisiae', 'Klebsiella pneumoniae',
            'Pseudomonas aeruginosa', 'Staphylococcus aureus', 'Streptococcus pneumoniae',
            'Proteus mirabilis', 'Enterococcus faecalis', 'Acinetobacter baumannii',
            'Salmonella typhi', 'Shigella flexneri', 'Candida albicans', 'Haemophilus influenzae',
            'Neisseria gonorrhoeae', 'Mycobacterium tuberculosis',
        ]);

        $this->seedTable('categories', [
            'STOOL TEST', 'URINE BIOCHEMISTRY', 'HEMATOLOGY', 'BIOCHEMISTRY',
            'SEROLOGY', 'MICROBIOLOGY', 'IMMUNOLOGY', 'ENDOCRINOLOGY',
            'COAGULATION', 'URINALYSIS', 'HORMONAL ASSAY', 'TUMOR MARKER',
        ], 'description');

        $this->seedTable('comments', [
            'PMTB', 'FU', 'INFLU', 'Pleural fluid analysis', 'Repeated sample advised',
            'Confirm with repeat test', 'Correlate clinically',
        ], 'content');

        $this->seedTable('end_notes', [
            'HVS C/S', 'STOOL C/S', 'URINE C/S', 'WOUND C/S', 'SPUTUM C/S',
            'BLOOD C/S', 'Sensitivity interpretation note',
        ], 'content');

        $this->seedTable('analyzers', [
            'Mindray BC-5000', 'Sysmex XN-550', 'Roche Cobas c311', 'ARCHITECT i1000SR',
            'Siemens Advia 1800', 'Beckman AU480', 'Erba XL 200', 'Humalyser 3500',
        ]);

        // Antibiotic groups + antibiotics (culture & sensitivity dictionaries)
        $groups = ['Penicillins', 'Cephalosporins', 'Fluoroquinolones', 'Macrolides', 'Aminoglycosides', 'Tetracyclines', 'Carbapenems', 'Glycopeptides'];
        $groupMap = [];
        foreach ($groups as $g) {
            $groupMap[$g] = $this->firstOrCreate('antibiotic_groups', $g)->id;
        }

        $antibiotics = [
            'AMIKACIN' => 'Aminoglycosides', 'AMOXYCILIN' => 'Penicillins', 'AMOXYCLAV' => 'Penicillins',
            'AMPICILLIN' => 'Penicillins', 'CARBENCILIN' => 'Penicillins', 'CEFEPIME' => 'Cephalosporins',
            'CEFIXIME' => 'Cephalosporins', 'CEFOPERAZONE SULBACTAM' => 'Cephalosporins',
            'CEFTAZIDIME' => 'Cephalosporins', 'CEFTRIAXONE' => 'Cephalosporins', 'CEPHALAXIN' => 'Cephalosporins',
            'CHLORAMPHENICOL' => null, 'CIPROFLOXACIN' => 'Fluoroquinolones', 'CLARITHROMYCIN' => 'Macrolides',
            'CLINDAMYCIN' => null, 'CLOXACILIN' => 'Penicillins', 'CO-TRIMOXAZOLE' => null,
            'COLISTIN' => null, 'DOXYCYCLINE' => 'Tetracyclines', 'ERYTHROMYCIN' => 'Macrolides',
            'GENTAMICIN' => 'Aminoglycosides', 'IMEPENUM' => 'Carbapenems', 'LEVOFLOXACIN' => 'Fluoroquinolones',
            'LINEZOLID' => null, 'MEROPENEM' => 'Carbapenems', 'OFLOXACIN' => 'Fluoroquinolones',
            'OXACILIN' => 'Penicillins', 'PENICILLIN G' => 'Penicillins', 'PIPERACILLIN TAZOBACTUM' => 'Penicillins',
            'TEICOPLANIN' => 'Glycopeptides', 'TETRACYCLINE' => 'Tetracyclines', 'TOBRAMYCIN' => 'Aminoglycosides',
            'VANCOMYCIN' => 'Glycopeptides', 'AZITHROMYCIN' => 'Macrolides', 'CEFUROXIME' => 'Cephalosporins',
            'NITROFURANTOIN' => null, 'NORFLOXACIN' => 'Fluoroquinolones', 'SPARFLOXACIN' => 'Fluoroquinolones',
            'AMPHOTERICIN B' => null, 'FLUCONAZOLE' => null, 'VORICONAZOLE' => null, 'NYSTATIN' => null,
        ];

        foreach ($antibiotics as $name => $group) {
            $antibiotic = $this->firstOrCreate('antibiotics', $name);
            $antibiotic->update([
                'antibiotic_group_id' => $group ? $groupMap[$group] : null,
                'active' => true,
            ]);
        }

        // Pick-list results used by culture & sensitivity
        $this->seedTable('picklist_results', ['Positive', 'Negative', 'Inconclusive', 'High', 'Low', 'Not Detected', 'Trace']);

        // Finding titles / report footers / remarks / dynamic stickers
        $this->seedTable('finding_titles', ['DENGUE', 'TYPHOID', 'MALARIA', 'URINE ROUTINE', 'STOOL ROUTINE', 'BLOOD CULTURE', 'COVID-19']);
        $this->seedTable('report_footers', [
            'This report is generated by computer.', 'Results should be interpreted in clinical context.',
            'Sample received in proper condition.', 'Thank you for choosing our laboratory.',
        ], 'content');
        $this->seedTable('remarks', [
            'Hemolyzed sample — repeat advised', 'Lipemic sample', 'Icteric sample',
            'Sample clotted', 'Insufficient sample', 'Rejected — expired container',
        ], 'content');
        $this->seedTable('dynamic_stickers', [
            'Standard Sample Sticker', 'Microbiology Sticker', 'Histopathology Sticker',
        ], 'template_content');
        $this->seedTable('tats', ['URGENT (STAT)', 'Routine (Same Day)', 'Special (24-48h)', 'Culture (3-5 days)']);
    }

    /**
     * Seed a simple dictionary table from a list of names.
     * Uses LabSetupItem with the concrete table via setTable().
     *
     * The optional extra column (description/content/abbreviation/...) is only
     * populated when the table actually has it, so dictionaries with different
     * shapes can share this helper safely.
     */
    private function seedTable(string $table, array $names, ?string $extraColumn = null): void
    {
        foreach ($names as $name) {
            $item = $this->firstOrCreate($table, $name);
            $data = ['active' => true];
            if ($extraColumn && \Illuminate\Support\Facades\Schema::hasColumn($table, $extraColumn)) {
                $data[$extraColumn] = $name;
            }
            $item->update($data);
        }
    }

    private function firstOrCreate(string $table, string $name): LabSetupItem
    {
        return (new LabSetupItem())->setTable($table)->firstOrCreate(['name' => $name], ['name' => $name]);
    }
}
