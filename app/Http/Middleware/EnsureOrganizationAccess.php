<?php

namespace App\Http\Middleware;

use App\BelongsToOrganization;
use App\Support\HasOrganization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizationAccess
{
    use HasOrganization;

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $organization = $this->getCurrentOrganization();

        if (! $user || ! $organization) {
            return $next($request);
        }

        if ($user->currentOrganization->id !== $organization->id) {
            abort(403, 'Contenu introuvable.');
        }

        foreach ($request->route()->parameters() as $parameter) {
            if (! is_string($parameter)) {
                continue;
            }

            $segments = explode('/', trim($parameter, '/'));

            if (count($segments) < 3) {
                continue;
            }

            [$prefix, $resource, $id] = $segments;

            if ($prefix !== 'resources' || ! is_numeric($id)) {
                continue;
            }

            $modelClass = $this->getModel($resource);

            if (! class_exists($modelClass)) {
                continue;
            }

            $model = $modelClass::find($id);

            if (! $model) {
                abort(404);
            }

            if ($model instanceof BelongsToOrganization && $model->getOrganizationId() !== $organization->id) {
                abort(403, 'Contenu introuvable.');
            }
        }

        return $next($request);
    }


    protected function getModel(string $resource)
    {
        $classes = [
            'notes' => \App\Models\Note::class,
            'projects' => \App\Models\Project::class,
            'project-editions' => \App\Models\ProjectEdition::class,
            'stock-items' => \App\Models\StockItem::class,
            'stock-categories' => \App\Models\StockCategory::class,
            'stock-locations' => \App\Models\StockLocation::class,
            'stock-lots' => \App\Models\StockLot::class,
            'tasks' => \App\Models\Task::class,
            'users' => \App\Models\User::class,
        ];

        return $classes[$resource];
    }
}
