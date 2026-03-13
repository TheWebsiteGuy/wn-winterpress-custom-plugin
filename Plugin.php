<?php
namespace Winterpress\Custom;

use System\Classes\PluginBase;
use Winter\Blog\Models\Post;
use Carbon\Carbon;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Site Customizations',
            'description' => 'Custom functionality for The Website Guy.',
            'author' => 'WebsiteGuy',
            'icon' => 'icon-globe'
        ];
    }

    public function boot()
    {
        \Event::listen('backend.form.extendFields', function ($widget) {
            if (!$widget->getController() instanceof \Winter\Blog\Controllers\Posts) {
                return;
            }

            if (!$widget->model instanceof \Winter\Blog\Models\Post) {
                return;
            }

            if (!$widget->model->exists) {
                if ($field = $widget->getField('published_at')) {
                    $field->value = Carbon::now();
                }


            }
        });
    }
}
