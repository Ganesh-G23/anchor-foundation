<?php

namespace App\Http\Controllers\AdminFrontend;

trait AdminCrudViews
{
    protected function genericList(string $title, string $activeTab, string $subTab, array $listConfig, array $extra = [])
    {
        return view('admin.generic.list', array_merge(
            $this->pageData($title, $activeTab, $subTab),
            ['listConfig' => $listConfig],
            $extra
        ));
    }

    protected function genericForm(string $title, string $activeTab, string $subTab, array $formConfig, array $extra = [])
    {
        return view('admin.generic.form', array_merge(
            $this->pageData($title, $activeTab, $subTab),
            ['formConfig' => $formConfig],
            $extra
        ));
    }

    protected function titleStatusColumns(): array
    {
        return [
            ['label' => 'Title', 'field' => 'title'],
            ['label' => 'Status', 'field' => 'status'],
        ];
    }

    protected function nameStatusColumns(): array
    {
        return [
            ['label' => 'Name', 'field' => 'name'],
            ['label' => 'Status', 'field' => 'status'],
        ];
    }

    protected function titleStatusFields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['1' => 'Active', '0' => 'Inactive']],
        ];
    }

    protected function nameStatusFields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['1' => 'Active', '0' => 'Inactive']],
        ];
    }
}
