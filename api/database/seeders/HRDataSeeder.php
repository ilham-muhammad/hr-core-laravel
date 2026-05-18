<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HRDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedJobGrades();
        $this->seedJobFamilies();
        $this->seedJobFunctions();
        $this->seedWorkLocations();
        $this->seedOrgUnits();
        $this->seedPositions();
        $this->seedEmployees();
        $this->seedMasterSettings();
    }

    private function seedJobGrades(): void
    {
        if (DB::table('job_grades')->count() > 0) return;

        $grades = [
            ['id' => $this->uuid(), 'grade_name' => 'Associate', 'grade_code' => 'G1', 'grade_level' => 1, 'job_level' => 'L1', 'sort_order' => 1],
            ['id' => $this->uuid(), 'grade_name' => 'Senior Associate', 'grade_code' => 'G2', 'grade_level' => 2, 'job_level' => 'L2', 'sort_order' => 2],
            ['id' => $this->uuid(), 'grade_name' => 'Lead', 'grade_code' => 'G3', 'grade_level' => 3, 'job_level' => 'L3', 'sort_order' => 3],
            ['id' => $this->uuid(), 'grade_name' => 'Manager', 'grade_code' => 'G4', 'grade_level' => 4, 'job_level' => 'L4', 'sort_order' => 4],
            ['id' => $this->uuid(), 'grade_name' => 'Senior Manager', 'grade_code' => 'G5', 'grade_level' => 5, 'job_level' => 'L5', 'sort_order' => 5],
            ['id' => $this->uuid(), 'grade_name' => 'Director', 'grade_code' => 'G6', 'grade_level' => 6, 'job_level' => 'L6', 'sort_order' => 6],
            ['id' => $this->uuid(), 'grade_name' => 'Senior Director', 'grade_code' => 'G7', 'grade_level' => 7, 'job_level' => 'L7', 'sort_order' => 7],
            ['id' => $this->uuid(), 'grade_name' => 'Vice President', 'grade_code' => 'G8', 'grade_level' => 8, 'job_level' => 'L8', 'sort_order' => 8],
        ];

        foreach ($grades as $g) {
            DB::table('job_grades')->insert(array_merge($g, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    private function seedJobFamilies(): void
    {
        if (DB::table('job_families')->count() > 0) return;

        $families = [
            ['id' => $this->uuid(), 'family_name' => 'Human Capital', 'family_code' => 'HC'],
            ['id' => $this->uuid(), 'family_name' => 'Finance & Accounting', 'family_code' => 'FIN'],
            ['id' => $this->uuid(), 'family_name' => 'Technology', 'family_code' => 'TECH'],
            ['id' => $this->uuid(), 'family_name' => 'Operations', 'family_code' => 'OPS'],
            ['id' => $this->uuid(), 'family_name' => 'Sales & Marketing', 'family_code' => 'SALES'],
            ['id' => $this->uuid(), 'family_name' => 'Legal & Compliance', 'family_code' => 'LEGAL'],
            ['id' => $this->uuid(), 'family_name' => 'Corporate', 'family_code' => 'CORP'],
        ];

        foreach ($families as $f) {
            DB::table('job_families')->insert(array_merge($f, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    private function seedJobFunctions(): void
    {
        if (DB::table('job_functions')->count() > 0) return;

        $funcs = [
            ['id' => $this->uuid(), 'function_name' => 'HC Services', 'function_code' => 'HC-SVC', 'family_code' => 'HC'],
            ['id' => $this->uuid(), 'function_name' => 'HC Business Partner', 'function_code' => 'HC-BP', 'family_code' => 'HC'],
            ['id' => $this->uuid(), 'function_name' => 'Recruitment', 'function_code' => 'HC-REC', 'family_code' => 'HC'],
            ['id' => $this->uuid(), 'function_name' => 'Training & Development', 'function_code' => 'HC-TRN', 'family_code' => 'HC'],
            ['id' => $this->uuid(), 'function_name' => 'Accounting', 'function_code' => 'FIN-ACC', 'family_code' => 'FIN'],
            ['id' => $this->uuid(), 'function_name' => 'Treasury', 'function_code' => 'FIN-TRES', 'family_code' => 'FIN'],
            ['id' => $this->uuid(), 'function_name' => 'Engineering', 'function_code' => 'TECH-ENG', 'family_code' => 'TECH'],
            ['id' => $this->uuid(), 'function_name' => 'Data & Analytics', 'function_code' => 'TECH-DATA', 'family_code' => 'TECH'],
            ['id' => $this->uuid(), 'function_name' => 'Supply Chain', 'function_code' => 'OPS-SUP', 'family_code' => 'OPS'],
            ['id' => $this->uuid(), 'function_name' => 'Business Development', 'function_code' => 'SALES-BD', 'family_code' => 'SALES'],
        ];

        foreach ($funcs as $f) {
            $familyId = DB::table('job_families')->where('family_code', $f['family_code'])->value('id');
            DB::table('job_functions')->insert([
                'id' => $f['id'],
                'function_name' => $f['function_name'],
                'function_code' => $f['function_code'],
                'job_family_id' => $familyId,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function seedWorkLocations(): void
    {
        if (DB::table('work_locations')->count() > 0) return;

        $locations = [
            ['id' => $this->uuid(), 'location_code' => 'JKT-HQ', 'location_name' => 'Jakarta HQ', 'location_type' => 'Headquarters', 'city' => 'Jakarta', 'address_line_1' => 'Jl. Sudirman No. 1'],
            ['id' => $this->uuid(), 'location_code' => 'JKT-CBD', 'location_name' => 'Jakarta CBD', 'location_type' => 'Office', 'city' => 'Jakarta', 'address_line_1' => 'Jl. MH Thamrin'],
            ['id' => $this->uuid(), 'location_code' => 'SUB', 'location_name' => 'Surabaya', 'location_type' => 'Branch', 'city' => 'Surabaya', 'address_line_1' => 'Jl. Basin Timur'],
            ['id' => $this->uuid(), 'location_code' => 'BDG', 'location_name' => 'Bandung', 'location_type' => 'Branch', 'city' => 'Bandung', 'address_line_1' => 'Jl. Asia Afrika'],
            ['id' => $this->uuid(), 'location_code' => 'UOB', 'location_name' => 'UOB City', 'location_type' => 'Office', 'city' => 'Jakarta', 'address_line_1' => 'UOB Building'],
        ];

        foreach ($locations as $l) {
            DB::table('work_locations')->insert(array_merge($l, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    private function seedOrgUnits(): void
    {
        if (DB::table('org_units')->count() > 0) return;

        // Directorates
        $dirHC = $this->uuid(); $dirFin = $this->uuid(); $dirTech = $this->uuid();

        DB::table('org_units')->insert([
            'id' => $dirHC, 'unit_code' => 'DIR-HC', 'unit_name' => 'Directorate Human Capital', 'unit_type' => 'Directorate', 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $dirFin, 'unit_code' => 'DIR-FIN', 'unit_name' => 'Directorate Finance', 'unit_type' => 'Directorate', 'status' => 'active', 'sort_order' => 2, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $dirTech, 'unit_code' => 'DIR-TECH', 'unit_name' => 'Directorate Technology', 'unit_type' => 'Directorate', 'status' => 'active', 'sort_order' => 3, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        // Divisions
        $divHCOps = $this->uuid(); $divHCRM = $this->uuid(); $divFinAcc = $this->uuid(); $divTechDev = $this->uuid();

        DB::table('org_units')->insert([
            'id' => $divHCOps, 'unit_code' => 'DIV-HC-OPS', 'unit_name' => 'Division HC Operations', 'unit_type' => 'Division', 'parent_unit_id' => $dirHC, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $divHCRM, 'unit_code' => 'DIV-HC-RM', 'unit_name' => 'Division HC Resource Management', 'unit_type' => 'Division', 'parent_unit_id' => $dirHC, 'status' => 'active', 'sort_order' => 2, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $divFinAcc, 'unit_code' => 'DIV-FIN-ACC', 'unit_name' => 'Division Accounting & Finance', 'unit_type' => 'Division', 'parent_unit_id' => $dirFin, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $divTechDev, 'unit_code' => 'DIV-TECH-DEV', 'unit_name' => 'Division Technology Development', 'unit_type' => 'Division', 'parent_unit_id' => $dirTech, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        // Departments
        DB::table('org_units')->insert([
            'id' => $this->uuid(), 'unit_code' => 'DEPT-HC-SVC', 'unit_name' => 'Department HC Services', 'unit_type' => 'Department', 'parent_unit_id' => $divHCOps, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $this->uuid(), 'unit_code' => 'DEPT-HC-BP', 'unit_name' => 'Department HC Business Partner', 'unit_type' => 'Department', 'parent_unit_id' => $divHCRM, 'status' => 'active', 'sort_order' => 2, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $this->uuid(), 'unit_code' => 'DEPT-FIN-GL', 'unit_name' => 'Department General Ledger', 'unit_type' => 'Department', 'parent_unit_id' => $divFinAcc, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('org_units')->insert([
            'id' => $this->uuid(), 'unit_code' => 'DEPT-TECH-ENG', 'unit_name' => 'Department Software Engineering', 'unit_type' => 'Department', 'parent_unit_id' => $divTechDev, 'status' => 'active', 'sort_order' => 1, 'effective_date' => '2024-01-01', 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function seedPositions(): void
    {
        if (DB::table('positions')->count() > 0) return;

        $positions = [
            ['code' => 'POS-HC-001', 'name' => 'HC Officer', 'family' => 'HC', 'func' => 'HC-SVC', 'grade' => 'G2'],
            ['code' => 'POS-HC-002', 'name' => 'HC Manager', 'family' => 'HC', 'func' => 'HC-SVC', 'grade' => 'G4'],
            ['code' => 'POS-HC-003', 'name' => 'Recruitment Specialist', 'family' => 'HC', 'func' => 'HC-REC', 'grade' => 'G3'],
            ['code' => 'POS-FIN-001', 'name' => 'Finance Analyst', 'family' => 'FIN', 'func' => 'FIN-ACC', 'grade' => 'G2'],
            ['code' => 'POS-FIN-002', 'name' => 'Finance Manager', 'family' => 'FIN', 'func' => 'FIN-ACC', 'grade' => 'G4'],
            ['code' => 'POS-TECH-001', 'name' => 'Software Engineer', 'family' => 'TECH', 'func' => 'TECH-ENG', 'grade' => 'G2'],
            ['code' => 'POS-TECH-002', 'name' => 'Senior Software Engineer', 'family' => 'TECH', 'func' => 'TECH-ENG', 'grade' => 'G3'],
            ['code' => 'POS-TECH-003', 'name' => 'Tech Lead', 'family' => 'TECH', 'func' => 'TECH-ENG', 'grade' => 'G4'],
            ['code' => 'POS-TECH-004', 'name' => 'Data Analyst', 'family' => 'TECH', 'func' => 'TECH-DATA', 'grade' => 'G2'],
            ['code' => 'POS-TECH-005', 'name' => 'IT Support Specialist', 'family' => 'TECH', 'func' => 'TECH-ENG', 'grade' => 'G1'],
        ];

        foreach ($positions as $p) {
            $familyId = DB::table('job_families')->where('family_code', $p['family'])->value('id');
            $funcId = DB::table('job_functions')->where('function_code', $p['func'])->value('id');
            $gradeId = DB::table('job_grades')->where('grade_code', $p['grade'])->value('id');
            $jobLevel = DB::table('job_grades')->where('grade_code', $p['grade'])->value('job_level');

            DB::table('positions')->insert([
                'id' => $this->uuid(),
                'position_code' => $p['code'],
                'position_title' => $p['name'],
                'job_family_id' => $familyId,
                'job_function_id' => $funcId,
                'job_grade_id' => $gradeId,
                'position_level' => $jobLevel,
                'position_type' => 'Individual Contributor',
                'is_active' => true,
                'effective_date' => '2024-01-01',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function seedEmployees(): void
    {
        if (DB::table('employees')->count() > 0) return;

        $employees = [
            ['name' => 'Ahmad Wijaya Kusuma', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-HC-SVC', 'pos' => 'POS-HC-001', 'email' => 'ahmad.kusuma@sapa.com'],
            ['name' => 'Budi Santoso', 'type' => 'Contract', 'status' => 'Active', 'unit' => 'DEPT-FIN-GL', 'pos' => 'POS-FIN-001', 'email' => 'budi.santoso@sapa.com'],
            ['name' => 'Citra Dewi Lestari', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-TECH-ENG', 'pos' => 'POS-TECH-001', 'email' => 'citra.lestari@sapa.com'],
            ['name' => 'Dewi Rahayu', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-HC-BP', 'pos' => 'POS-HC-002', 'email' => 'dewi.rahayu@sapa.com'],
            ['name' => 'Eko Prasetyo', 'type' => 'Contract', 'status' => 'Active', 'unit' => 'DEPT-TECH-ENG', 'pos' => 'POS-TECH-002', 'email' => 'eko.prasetyo@sapa.com'],
            ['name' => 'Fitri Handayani', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-HC-SVC', 'pos' => 'POS-HC-003', 'email' => 'fitri.handayani@sapa.com'],
            ['name' => 'Gunawan Hidayat', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-FIN-GL', 'pos' => 'POS-FIN-002', 'email' => 'gunawan.hidayat@sapa.com'],
            ['name' => 'Hendra Wijaya', 'type' => 'Contract', 'status' => 'Active', 'unit' => 'DEPT-TECH-ENG', 'pos' => 'POS-TECH-003', 'email' => 'hendra.wijaya@sapa.com'],
            ['name' => 'Indah Permata', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-HC-BP', 'pos' => 'POS-HC-001', 'email' => 'indah.permata@sapa.com'],
            ['name' => 'Joko Anwar', 'type' => 'Permanent', 'status' => 'Active', 'unit' => 'DEPT-TECH-ENG', 'pos' => 'POS-TECH-004', 'email' => 'joko.anwar@sapa.com'],
        ];

        foreach ($employees as $i => $emp) {
            $empId = $this->uuid();
            $profileId = $this->uuid();
            $assignmentId = $this->uuid();
            $empNum = 'EMP-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            $unitId = DB::table('org_units')->where('unit_code', $emp['unit'])->value('id');
            $posId = DB::table('positions')->where('position_code', $emp['pos'])->value('id');

            DB::table('employees')->insert([
                'id' => $empId,
                'employee_number' => $empNum,
                'first_name' => $emp['name'],
                'last_name' => '',
                'corporate_email' => $emp['email'],
                'employment_type' => $emp['type'],
                'employment_status' => $emp['status'],
                'current_status' => $emp['status'],
                'is_active' => true,
                'active_assignment_id' => $assignmentId,
                'source_system' => 'SAPA-HC',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('employee_profiles')->insert([
                'id' => $profileId,
                'employee_id' => $empId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('employee_assignments')->insert([
                'id' => $assignmentId,
                'employee_id' => $empId,
                'org_unit_id' => $unitId,
                'position_id' => $posId,
                'employment_type' => $emp['type'],
                'assignment_type' => 'Primary',
                'is_primary' => true,
                'start_date' => '2024-01-01',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function seedMasterSettings(): void
    {
        if (DB::table('hr_master_settings')->count() > 0) return;

        $settings = [
            ['category' => 'employment_type', 'key' => 'Permanent', 'value' => 'Permanent'],
            ['category' => 'employment_type', 'key' => 'Contract', 'value' => 'Contract'],
            ['category' => 'employment_type', 'key' => 'Secondment', 'value' => 'Secondment'],
            ['category' => 'employment_status', 'key' => 'Active', 'value' => 'Active'],
            ['category' => 'employment_status', 'key' => 'Inactive', 'value' => 'Inactive'],
            ['category' => 'job_level', 'key' => 'L1', 'value' => 'L1 - Associate'],
            ['category' => 'job_level', 'key' => 'L2', 'value' => 'L2 - Senior Associate'],
            ['category' => 'job_level', 'key' => 'L3', 'value' => 'L3 - Lead'],
            ['category' => 'job_level', 'key' => 'L4', 'value' => 'L4 - Manager'],
            ['category' => 'unit_type', 'key' => 'Directorate', 'value' => 'Directorate'],
            ['category' => 'unit_type', 'key' => 'Division', 'value' => 'Division'],
            ['category' => 'unit_type', 'key' => 'Department', 'value' => 'Department'],
            ['category' => 'document_type', 'key' => 'KTP', 'value' => 'KTP (Identity Card)'],
            ['category' => 'document_type', 'key' => 'NPWP', 'value' => 'NPWP (Tax ID)'],
            ['category' => 'document_type', 'key' => 'IJAZAH', 'value' => 'Diploma/Degree Certificate'],
            ['category' => 'document_type', 'key' => 'KONTAK', 'value' => 'Employment Contract'],
            ['category' => 'lifecycle_event_type', 'key' => 'Transfer', 'value' => 'Transfer'],
            ['category' => 'lifecycle_event_type', 'key' => 'Promotion', 'value' => 'Promotion'],
            ['category' => 'lifecycle_event_type', 'key' => 'Resignation', 'value' => 'Resignation'],
            ['category' => 'lifecycle_event_type', 'key' => 'Retirement', 'value' => 'Retirement'],
            ['category' => 'work_location', 'key' => 'JKT-HQ', 'value' => 'Jakarta HQ'],
            ['category' => 'change_request_category', 'key' => 'Personal', 'value' => 'Personal Data Change'],
            ['category' => 'change_request_category', 'key' => 'Employment', 'value' => 'Employment Change'],
        ];

        foreach ($settings as $s) {
            DB::table('hr_master_settings')->insert([
                'id' => $this->uuid(),
                'category' => $s['category'],
                'setting_key' => $s['key'],
                'setting_value' => $s['value'],
                'is_active' => true,
                'effective_date' => '2024-01-01',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function uuid(): string
    {
        return (string) Str::uuid();
    }
}