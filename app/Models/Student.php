<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Program;
use App\Models\Department;
use App\Models\Section;
class Student extends Model
{
    use HasFactory;

protected $fillable = [
    'user_id',
    'student_id',
    'name',
    'email',
    'phone',
    'department_id',
    'program_id',
    'section_id',
    'program_level',
    'study_mode',
    'status',
];

    /**
     * Student belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
 * Student belongs to a Program.
 */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Student belongs to a Department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    
    public function section(): BelongsTo
{
    return $this->belongsTo(Section::class);
}

    /**
     * Student has many Grades
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Student belongs to many Courses
     */
    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'student_course',
            'student_id',
            'course_id'
        )->withPivot([
            'academic_year',
            'semester',
        ]);
    }

    /**
     * Calculate GPA
     */
    public function calculateGPA($academic_year = null, $semester = null)
    {
        $grades = $this->grades()
            ->with('course')
            ->when($academic_year, function ($query) use ($academic_year) {
                $query->where('academic_year', $academic_year);
            })
            ->when($semester, function ($query) use ($semester) {
                $query->where('semester', $semester);
            })
            ->get();

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($grades as $grade) {

            if ($grade->course) {

                $creditHours = $grade->course->credit_hours;
                $gradePoint = $grade->grade_point;

                $totalPoints += ($gradePoint * $creditHours);
                $totalCredits += $creditHours;
            }
        }

        if ($totalCredits == 0) {
            return 0.00;
        }

        return round($totalPoints / $totalCredits, 2);
    }

    /**
     * Calculate CGPA
     */
    public function calculateCGPA()
    {
        $grades = $this->grades()
            ->with('course')
            ->get();

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($grades as $grade) {

            if ($grade->course) {

                $creditHours = $grade->course->credit_hours;
                $gradePoint = $grade->grade_point;

                $totalPoints += ($gradePoint * $creditHours);
                $totalCredits += $creditHours;
            }
        }

        if ($totalCredits == 0) {
            return 0.00;
        }

        return round($totalPoints / $totalCredits, 2);
    }

    /**
     * Student Transcript
     */
    public function transcript()
    {
        return $this->grades()
            ->with('course')
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();
    }

    /**
     * Semester Summary
     */
    public function semesterSummary()
    {
        $grades = $this->grades()
            ->with('course')
            ->get()
            ->groupBy([
                'academic_year',
                'semester',
            ]);

        $summary = [];

        foreach ($grades as $year => $semesters) {

            foreach ($semesters as $semester => $items) {

                $totalPoints = 0;
                $totalCredits = 0;

                foreach ($items as $grade) {

                    if ($grade->course) {

                        $credit = $grade->course->credit_hours;

                        $totalPoints +=
                            ($grade->grade_point * $credit);

                        $totalCredits += $credit;
                    }
                }

                $summary[] = [
                    'academic_year' => $year,
                    'semester'      => $semester,
                    'credits'       => $totalCredits,
                    'gpa'           => $totalCredits > 0
                        ? round(
                            $totalPoints / $totalCredits,
                            2
                        )
                        : 0.00,
                ];
            }
        }

        return $summary;
    }
}