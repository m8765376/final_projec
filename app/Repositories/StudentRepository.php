<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentRepository extends BaseRepository
{
    public function __construct(Student $model)
    {
        parent::__construct($model);
    }

    public function getBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('school_id', $schoolId)
            ->with(['user', 'class', 'branch'])
            ->latest()
            ->paginate($perPage);
    }

    public function getByClass(int $classId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('class_id', $classId)
            ->with('user')
            ->where('status', 'active')
            ->get();
    }

    public function search(int $schoolId, string $term): LengthAwarePaginator
    {
        return $this->model->where('school_id', $schoolId)
            ->whereHas('user', function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            })
            ->with(['user', 'class'])
            ->paginate(15);
    }
}
