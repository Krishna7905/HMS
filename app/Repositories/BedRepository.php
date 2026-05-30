<?php

namespace App\Repositories;

use App\Interfaces\BedRepositoryInterface;
use App\Models\Bed;

class BedRepository implements BedRepositoryInterface
{
    public function all()
    {
        return Bed::all();
    }

    public function find($id)
    {
        return Bed::findOrFail($id);
    }

    public function create(array $data)
    {
        return Bed::create($data);
    }

    public function update($id, array $data)
    {
        $bed = $this->find($id);
        $bed->update($data);
        return $bed;
    }

    public function delete($id)
    {
        $bed = $this->find($id);
        return $bed->delete();
    }
}
