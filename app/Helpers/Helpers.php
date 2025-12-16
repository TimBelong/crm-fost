<?php

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

if (!function_exists('theme')) {
    function theme()
    {
        return app(App\Core\Theme::class);
    }
}

if (!function_exists('getName')) {
    /**
     * Get product name
     *
     * @return void
     */
    function getName()
    {
        return config('settings.KT_THEME');
    }
}

if (!function_exists('selectList')) {
    function selectList(Builder $query, int $page): array
    {
        $limit = 20;
        $offset = ($page - 1) * $limit;

        return [
            'results' => $query->offset($offset)->limit($limit)->get()->toArray(),
            'total_count' => $query->count(),
        ];
    }
}

if (!function_exists('selectItems')) {
    function selectItems(mixed $paramId, string $paramName, array $formParams = []): array
    {
        $formParams = $formParams ?? [];
        $formParams = collect($formParams);

        $formParams->add(
            [
                'id' => $paramId,
                'text' => $paramName,
            ]
        );

        return $formParams->unique('id')->toArray();
    }
}

if (!function_exists('unselectItems')) {
    function unselectItems(?int $paramId, array $formParams = []): array
    {
        $formParams = collect($formParams);

        $index = $formParams->search(fn($item) => $item['id'] == $paramId);

        if ($index !== false) {
            $formParams->forget($index);
        }

        return $formParams->values()->toArray();
    }
}

if (!function_exists('validationMessages')) {
    function validationMessages(): array
    {
        return
            [
                'required' => __('Field is required'),
                'integer' => __('Field must be integer'),
                'numeric' => __('Field must be numeric'),
                'string' => __('Field must be string'),
            ];
    }
}

if (!function_exists('getClassName')) {
    /**
     * @return string
     */
    function getClassName(string $classname)
    {
        if ($pos = strrpos($classname, '\\')) {
            return substr($classname, $pos + 1);
        }

        return $pos;
    }
}

if (!function_exists('getClassNamespace')) {
    /**
     * @return string
     */
    function getClassNamespace(string $classname): ?string
    {
        $fullNamespace = null;

        foreach (get_declared_classes() as $class) {
            if (str_ends_with($class, "\\{$classname}")) {
                $fullNamespace = $class;
                break;
            }
        }

        return $fullNamespace; // Outputs: App\Models\Files (if it exists)
    }
}

if (!function_exists('dtAjaxData')) {
    /**
     * Get product name
     *
     * @return array
     */
    function dtAjaxData(): array
    {
        return
            [
                'type' => 'GET',
                'data' => 'function(d) { 
                    
                        $(".form-control").each(function () {
                            let i = $(this).attr("name");
                            d[i] = $(this).val();
                        }); 
                        
                        $(".form-select").each(function () {
                            let i = $(this).attr("name");
                            d[i] = $(this).val();
                        }); 
                    }',
            ];
    }
}

if (!function_exists('dtLang')) {
    /**
     * Get product name
     *
     * @return array
     */
    function dtLang(): array
    {
        if (app()->getLocale() == 'de') {
            return [
                'url' => asset('assets/plugins/custom/datatables/i18n/de.json'),
            ];
        }

        if (app()->getLocale() == 'cs') {
            return [
                'url' => asset('assets/plugins/custom/datatables/i18n/cs.json'),
            ];
        }

        return [];
    }
}

if (!function_exists('dtDrawScripts')) {
    /**
     * @param string $path
     *
     * @return string
     */
    function dtDrawScripts(string $path): string
    {
        return 'function() {' . file_get_contents(resource_path($path)) . '}';
    }
}

if (!function_exists('rangeDateFrom')) {
    /**
     * @param string|null $daterange
     *
     * @return string
     */
    function rangeDateFrom(?string $daterange = null): string
    {
        if (!$daterange) {
            return '';
        }

        $date = explode(' - ', $daterange);

        return $date[0];
    }
}

if (!function_exists('rangeDateTo')) {
    /**
     * @param string|null $daterange
     *
     * @return string
     */
    function rangeDateTo(?string $daterange = null): string
    {
        if (!$daterange) {
            return '';
        }

        $date = explode(' - ', $daterange);

        return $date[1];
    }
}

if (!function_exists('loggedUser')) {
    /**
     * @param int $userId
     *
     * @return bool
     */
    function loggedUser(int $userId): bool
    {
        if (Auth::check()) {
            return $userId == Auth::user()->id;
        }

        return false;
    }
}

if (!function_exists('searchDates')) {
    /**
     * Search dates
     *
     * @param Builder     $builder
     * @param string      $table
     * @param string      $column
     * @param string|null $term
     *
     * @return Builder
     */
    function searchDates(Builder $builder, string $table, string $column, ?string $term = ''): Builder
    {
        // Normalize the input term
        // 1. Full Date (d.m.YYYY)
        if (preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $term)) {
            // Convert `d.m.YYYY` to `Y-m-d` for database comparison
            $date = \DateTime::createFromFormat('d.m.Y', $term);
            if ($date) {
                $builder->orWhere($column, '=', $date->format('Y-m-d'));
            }
        } // 2. Partial Date (DD.MM)
        elseif (preg_match('/^\d{2}\.\d{2}$/', $term)) {
            // Match day and month (ignoring the year)
            $builder->orWhereRaw("DATE_FORMAT($table.$column, '%d.%m') = ?", [$term]);
        } // 3. Year and Month (YYYY-MM)
        elseif (preg_match('/^\d{4}-\d{2}$/', $term)) {
            // Match the year and month
            $builder->orWhereRaw("DATE_FORMAT($table.$column, '%Y-%m') = ?", [$term]);
        } // 4. Month and Year (e.g., "June 2024" or "2024 June")
        elseif (preg_match('/^\w+\s\d{4}$/i', $term) || preg_match('/^\d{4}\s\w+$/i', $term)) {
            $parsedDate = date_create_from_format('F Y', $term) ?: date_create_from_format('Y F', $term);
            if ($parsedDate) {
                $builder->orWhereRaw("DATE_FORMAT($table.$column, '%Y-%m') = ?", [$parsedDate->format('Y-m')]);
            }
        } // 5. Day and Month (e.g., "20 June" or "June 20")
        elseif (preg_match('/^\d{1,2}\s\w+$/i', $term) || preg_match('/^\w+\s\d{1,2}$/i', $term)) {
            $parsedDate = date_create_from_format('j F', $term) ?: date_create_from_format('F j', $term);
            if ($parsedDate) {
                $builder->orWhereRaw("DATE_FORMAT($table.$column, '%d.%m') = ?", [$parsedDate->format('d.m')]);
            }
        } // 6. Year Only (YYYY)
        elseif (preg_match('/^\d{4}$/', $term)) {
            // Match the year
            $builder->orWhereRaw("YEAR($table.$column) = ?", [$term]);
        } // 7. Free-form date parsing (optional fallback for ambiguous terms)
        else {
            $parsedDate = strtotime($term);
            if ($parsedDate) {
                $builder->orWhere($column, '=', date('Y-m-d', $parsedDate));
            }
        }

        // Return the results
        return $builder;
    }
}

if (!function_exists('addHtmlAttribute')) {
    /**
     * Add HTML attributes by scope
     *
     * @param $scope
     * @param $name
     * @param $value
     *
     * @return void
     */
    function addHtmlAttribute($scope, $name, $value)
    {
        theme()->addHtmlAttribute($scope, $name, $value);
    }
}

if (!function_exists('addHtmlAttributes')) {
    /**
     * Add multiple HTML attributes by scope
     *
     * @param $scope
     * @param $attributes
     *
     * @return void
     */
    function addHtmlAttributes($scope, $attributes)
    {
        theme()->addHtmlAttributes($scope, $attributes);
    }
}

if (!function_exists('addHtmlClass')) {
    /**
     * Add HTML class by scope
     *
     * @param $scope
     * @param $value
     *
     * @return void
     */
    function addHtmlClass($scope, $value)
    {
        theme()->addHtmlClass($scope, $value);
    }
}

if (!function_exists('printHtmlAttributes')) {
    /**
     * Print HTML attributes for the HTML template
     *
     * @param $scope
     *
     * @return string
     */
    function printHtmlAttributes($scope)
    {
        return theme()->printHtmlAttributes($scope);
    }
}

if (!function_exists('printHtmlClasses')) {
    /**
     * Print HTML classes for the HTML template
     *
     * @param $scope
     * @param $full
     *
     * @return string
     */
    function printHtmlClasses($scope, $full = true)
    {
        return theme()->printHtmlClasses($scope, $full);
    }
}

if (!function_exists('getSvgIcon')) {
    /**
     * Get SVG icon content
     *
     * @param $path
     * @param $classNames
     * @param $folder
     *
     * @return string
     */
    function getSvgIcon($path, $classNames = 'svg-icon', $folder = 'assets/media/icons/')
    {
        return theme()->getSvgIcon($path, $classNames, $folder);
    }
}

if (!function_exists('setModeSwitch')) {
    /**
     * Set dark mode enabled status
     *
     * @param $flag
     *
     * @return void
     */
    function setModeSwitch($flag)
    {
        theme()->setModeSwitch($flag);
    }
}

if (!function_exists('isModeSwitchEnabled')) {
    /**
     * Check dark mode status
     *
     * @return void
     */
    function isModeSwitchEnabled()
    {
        return theme()->isModeSwitchEnabled();
    }
}

if (!function_exists('setModeDefault')) {
    /**
     * Set the mode to dark or light
     *
     * @param $mode
     *
     * @return void
     */
    function setModeDefault($mode)
    {
        theme()->setModeDefault($mode);
    }
}

if (!function_exists('getModeDefault')) {
    /**
     * Get current mode
     *
     * @return void
     */
    function getModeDefault()
    {
        return theme()->getModeDefault();
    }
}

if (!function_exists('setDirection')) {
    /**
     * Set style direction
     *
     * @param $direction
     *
     * @return void
     */
    function setDirection($direction)
    {
        theme()->setDirection($direction);
    }
}

if (!function_exists('getDirection')) {
    /**
     * Get style direction
     *
     * @return void
     */
    function getDirection()
    {
        return theme()->getDirection();
    }
}

if (!function_exists('isRtlDirection')) {
    /**
     * Check if style direction is RTL
     *
     * @return void
     */
    function isRtlDirection()
    {
        return theme()->isRtlDirection();
    }
}

if (!function_exists('extendCssFilename')) {
    /**
     * Extend CSS file name with RTL or dark mode
     *
     * @param $path
     *
     * @return void
     */
    function extendCssFilename($path)
    {
        return theme()->extendCssFilename($path);
    }
}

if (!function_exists('includeFavicon')) {
    /**
     * Include favicon from settings
     *
     * @return string
     */
    function includeFavicon()
    {
        return theme()->includeFavicon();
    }
}

if (!function_exists('includeFonts')) {
    /**
     * Include the fonts from settings
     *
     * @return string
     */
    function includeFonts()
    {
        return theme()->includeFonts();
    }
}

if (!function_exists('getGlobalAssets')) {
    /**
     * Get the global assets
     *
     * @param $type
     *
     * @return array
     */
    function getGlobalAssets($type = 'js')
    {
        return theme()->getGlobalAssets($type);
    }
}

if (!function_exists('addVendors')) {
    /**
     * Add multiple vendors to the page by name. Refer to settings KT_THEME_VENDORS
     *
     * @param $vendors
     *
     * @return void
     */
    function addVendors($vendors)
    {
        theme()->addVendors($vendors);
    }
}

if (!function_exists('addVendor')) {
    /**
     * Add single vendor to the page by name. Refer to settings KT_THEME_VENDORS
     *
     * @param $vendor
     *
     * @return void
     */
    function addVendor($vendor)
    {
        theme()->addVendor($vendor);
    }
}

if (!function_exists('addJavascriptFile')) {
    /**
     * Add custom javascript file to the page
     *
     * @param $file
     *
     * @return void
     */
    function addJavascriptFile($file)
    {
        theme()->addJavascriptFile($file);
    }
}

if (!function_exists('addCssFile')) {
    /**
     * Add custom CSS file to the page
     *
     * @param $file
     *
     * @return void
     */
    function addCssFile($file)
    {
        theme()->addCssFile($file);
    }
}

if (!function_exists('getVendors')) {
    /**
     * Get vendor files from settings. Refer to settings KT_THEME_VENDORS
     *
     * @param $type
     *
     * @return array
     */
    function getVendors($type)
    {
        return theme()->getVendors($type);
    }
}

if (!function_exists('getCustomJs')) {
    /**
     * Get custom js files from the settings
     *
     * @return array
     */
    function getCustomJs()
    {
        return theme()->getCustomJs();
    }
}

if (!function_exists('getCustomCss')) {
    /**
     * Get custom css files from the settings
     *
     * @return array
     */
    function getCustomCss()
    {
        return theme()->getCustomCss();
    }
}

if (!function_exists('getHtmlAttribute')) {
    /**
     * Get HTML attribute based on the scope
     *
     * @param $scope
     * @param $attribute
     *
     * @return array
     */
    function getHtmlAttribute($scope, $attribute)
    {
        return theme()->getHtmlAttribute($scope, $attribute);
    }
}

if (!function_exists('isUrl')) {
    /**
     * Get HTML attribute based on the scope
     *
     * @param $url
     *
     * @return mixed
     */
    function isUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL);
    }
}

if (!function_exists('image')) {
    /**
     * Get image url by path
     *
     * @param $path
     *
     * @return string
     */
    function image($path)
    {
        return asset('assets/media/' . $path);
    }
}

if (!function_exists('getIcon')) {
    /**
     * Get icon
     *
     * @param $path
     *
     * @return string
     */
    function getIcon($name, $class = '', $type = '', $tag = 'span')
    {
        return theme()->getIcon($name, $class, $type, $tag);
    }
}

if (!function_exists('generateOrderInternalNumber')) {
    /**
     * Generate a unique internal order number based on date and time
     *
     * @param string|null $date Optional date string to use as base
     * @return string Generated internal order number in format YmdHis
     */
    function generateOrderInternalNumber(?string $date = null): string
    {
        $date = date('Ymd', strtotime($date));
        $time = date('His');
        usleep(100);
        return "$date$time";
    }
}
