<?php

namespace Galtsevt\AppConf\app\Http;

use App\Http\Controllers\Controller;
use Galtsevt\AppConf\app\Models\Setting;
use Galtsevt\AppConf\app\Resources\FormElementContainerResource;
use Galtsevt\AppConf\app\Services\ConfigService;
use Galtsevt\LaravelSeo\App\Facades\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;

class ConfigController extends Controller
{
    /**
     * @param ConfigService $service
     * @param string|null $name
     * @return Response
     */
    public function index(ConfigService $service, string $name = null): Response
    {
        Seo::metaData()->setTitle('Настройки');
        $service->setGroup($name ?? 'main');
        Seo::breadcrumbs()->add('Настройки');

        $formElementContainers = FormElementContainerResource::collection($service->getFormElementContainers());
        $image = null;
        
        // Check each container for model and get images
        foreach ($formElementContainers->resource as $container) {
            if ($container->model) {
                $modelClass = $container->model;
                $image = Setting::image($modelClass);
                break; // Found images, no need to check other containers
            }
        }
        return inertia('Modules/Settings/Index', [
            'formElementContainers' => $formElementContainers,
            'group' => $name,
            'envArray' => Auth::user()['role'] == 5 ? ConfigService::getEnvFile() : null,
            'image' => $image ?? null
        ]);
    }

    /**
     * @param Request $request
     * @param ConfigService $service
     * @param string|null $name
     * @return bool
     */
    public function save(Request $request, ConfigService $service, string $name = null): bool
    {
        $service->setGroup($name ?? 'main');
        $service->save($request);
        return true;
    }
}
