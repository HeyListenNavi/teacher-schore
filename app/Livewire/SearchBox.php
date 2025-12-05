<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\University;
use App\Models\Campus;
use App\Models\Professor;

class SearchBox extends Component
{
    public $universities;
    public $campuses;
    
    // Propiedades del formulario
    public $selectedUniversityId = null;
    public $selectedCampusId = null;
    public $searchQuery = '';
    
    // Propiedades visuales (Nombres)
    public $selectedUniversityName = 'Selecciona Universidad';
    public $selectedCampusName = 'Campus';
    
    public $suggestions = [];

    public function mount()
    {
        $this->universities = University::all();
        $this->campuses = collect(); 
    }
    
    public function selectUniversity($universityId)
    {
        $this->selectedUniversityId = $universityId;
        $university = $this->universities->find($universityId);

        if ($university) {
            $this->selectedUniversityName = $university->name;
        } else {
            $this->selectedUniversityName = 'Selecciona Universidad';
        }

        // Resetear campus al cambiar universidad
        $this->selectedCampusId = null;
        $this->selectedCampusName = 'Campus';
        $this->campuses = Campus::where('university_id', $universityId)->get();
        
        // Si hay campus disponibles, cambiamos el texto placeholder
        if ($this->campuses->count() > 0) {
            $this->selectedCampusName = 'Selecciona Campus';
        }
    }

    public function selectCampus($campusId)
    {
        $this->selectedCampusId = $campusId;
        $campus = $this->campuses->find($campusId);
        
        if ($campus) {
            $this->selectedCampusName = $campus->name;
        }
    }

    public function updatedSearchQuery()
    {
        $this->suggestions = [];
        
        // CORRECCIÓN: Permitir búsqueda desde 2 caracteres para mejor experiencia
        if (strlen($this->searchQuery) < 2) {
            return;
        }

        // CORRECCIÓN IMPORTANTE: Agregar 'campus_id' al select para que funcione la relación
        $query = Professor::select('id', 'name', 'campus_id')
            ->with('campus.university')
            ->where('name', 'like', '%' . $this->searchQuery . '%');

        if ($this->selectedUniversityId) {
            $query->whereHas('campus', function ($q) {
                $q->where('university_id', $this->selectedUniversityId);
                
                if ($this->selectedCampusId) {
                    $q->where('id', $this->selectedCampusId);
                }
            });
        }
        
        $this->suggestions = $query->limit(5)->get();
    }

    public function search()
    {
        return redirect()->route('professors.index', [
            'university_id' => $this->selectedUniversityId,
            'campus_id' => $this->selectedCampusId,
            'query' => $this->searchQuery,
        ]);
    }

    public function render()
    {
        return view('livewire.search-box');
    }
}