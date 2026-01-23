<?php

namespace App\Hiker\Resources\Tasks;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class TaskFlows extends FlowsRepository
{
    public function index(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Views\IndexView::class);
    }

    public function userIndex(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Views\UserIndexView::class);
    }

    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\TaskForm::class)
            ->chain('create');
    }

    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->save(Nodes\NewAssignment::class)
            ->chain('read');
    }

    public function edit(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->run(Nodes\PrepareTask::class)
            ->show(Forms\TaskForm::class)
            ->chain('update');
    }

    public function update(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->save(Nodes\EditAssignment::class)
            ->chain('read');
    }

    public function read(): Roadmap
    {
        return roadmap()
            ->show(Views\SingleView::class);
    }

    public function remove(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\DeleteForm::class)
            ->chain('delete');
    }

    public function delete(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Delete::class)
            ->chain('index');
    }

    public function complete(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->save(Nodes\Complete::class)
            ->chain('read');
    }
}
