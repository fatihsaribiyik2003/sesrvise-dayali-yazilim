<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Application;
use Livewire\Attributes\Validate;

class ApplicationForm extends Form
{
    public ?Application $application = null;
    
    public $id;
    public $name;
    public $surname;
    public $phone;
    public $email;
    
    public $data = [
        'reference_name' => null,
        'birth_date' => null,
        'birth_place' => null,
        'father_name' => null,
        'mother_name' => null,
        'gender' => null,
        'citizenship_status' => null,
        'nationality' => null,
        'passport_number' => null,
        'full_address' => null,
        'graduation_date' => null,
        'graduated_school' => null,
        'school_location' => null,
        'graduation_gpa' => null,
        'interested_degree' => null,
        'preferred_university_1' => null,
        'preferred_university_2' => null,
        'preferred_program' => null,
        'preferred_language' => null,
        'portrait_photo_path' => null,
        'passport_path' => null,
        'diploma_path' => null,
        'transcript_path' => null,
    ];

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'data.reference_name' => 'nullable|string|max:255',
            'data.birth_date' => 'required|date',
            'data.birth_place' => 'required|string|max:255',
            'data.father_name' => 'required|string|max:255',
            'data.mother_name' => 'required|string|max:255',
            'data.gender' => 'required|string|in:Female,Male,Other',
            'data.citizenship_status' => 'required|string|max:255',
            'data.nationality' => 'required|string|max:255',
            'data.passport_number' => 'required|string|max:255',
            'data.full_address' => 'required|string|max:2000',
            'data.graduation_date' => 'required|date',
            'data.graduated_school' => 'required|string|max:255',
            'data.school_location' => 'required|string|max:255',
            'data.graduation_gpa' => 'nullable|string|max:255',
            'data.interested_degree' => 'required|string|in:Associate,Bachelor,Master,PhD',
            'data.preferred_university_1' => 'nullable|string|max:255',
            'data.preferred_university_2' => 'nullable|string|max:255',
            'data.preferred_program' => 'nullable|string|max:255',
            'data.preferred_language' => 'required|string|in:Turkish,English',
            'data.portrait_photo_path' => 'nullable|string',
            'data.passport_path' => 'nullable|string',
            'data.diploma_path' => 'nullable|string',
            'data.transcript_path' => 'nullable|string',
        ];
    }

    public function set(Application $application)
    {
        $this->application = $application;
        $this->id = $application->id;
        $this->name = $application->name;
        $this->surname = $application->surname;
        $this->phone = $application->phone;
        $this->email = $application->email;
        $this->data = array_merge($this->data, (array) $application->data);
    }

    public function save()
    {
        $this->validate();

        return Application::updateOrCreate([
            'id' => $this->id
        ],[
            'name' => $this->name,
            'surname' => $this->surname,
            'phone' => $this->phone,
            'email' => $this->email,
            'data' => [
                'reference_name' => $this->data['reference_name'] ?? null,
                'birth_date' => $this->data['birth_date'] ?? null,
                'birth_place' => $this->data['birth_place'] ?? null,
                'father_name' => $this->data['father_name'] ?? null,
                'mother_name' => $this->data['mother_name'] ?? null,
                'gender' => $this->data['gender'] ?? null,
                'citizenship_status' => $this->data['citizenship_status'] ?? null,
                'nationality' => $this->data['nationality'] ?? null,
                'passport_number' => $this->data['passport_number'] ?? null,
                'full_address' => $this->data['full_address'] ?? null,
                'graduation_date' => $this->data['graduation_date'] ?? null,
                'graduated_school' => $this->data['graduated_school'] ?? null,
                'school_location' => $this->data['school_location'] ?? null,
                'graduation_gpa' => $this->data['graduation_gpa'] ?? null,
                'interested_degree' => $this->data['interested_degree'] ?? null,
                'preferred_university_1' => $this->data['preferred_university_1'] ?? null,
                'preferred_university_2' => $this->data['preferred_university_2'] ?? null,
                'preferred_program' => $this->data['preferred_program'] ?? null,
                'preferred_language' => $this->data['preferred_language'] ?? null,
                'portrait_photo_path' => $this->data['portrait_photo_path'] ?? null,
                'passport_path' => $this->data['passport_path'] ?? null,
                'diploma_path' => $this->data['diploma_path'] ?? null,
                'transcript_path' => $this->data['transcript_path'] ?? null,
            ],
        ]);
    }
}
