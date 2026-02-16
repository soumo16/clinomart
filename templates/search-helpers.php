<?php

if (!function_exists('normalize_category_name')) {
    function normalize_category_name($value)
    {
        $value = strtolower(trim((string)$value));
        if ($value === 'ayurveda') {
            return 'ayurvedic';
        }
        if (in_array($value, ['allopathy', 'homeopathy', 'ayurvedic'], true)) {
            return $value;
        }
        return '';
    }
}

if (!function_exists('infer_categories_from_inputs')) {
    function infer_categories_from_inputs($explicitType, $searchTerm, $preselected = [])
    {
        $categories = [];

        if (is_array($preselected)) {
            foreach ($preselected as $cat) {
                $normalized = normalize_category_name($cat);
                if ($normalized !== '') {
                    $categories[$normalized] = true;
                }
            }
        }

        $typeCategory = normalize_category_name($explicitType);
        if ($typeCategory !== '') {
            $categories[$typeCategory] = true;
        }

        $term = strtolower((string)$searchTerm);
        foreach (['allopathy', 'homeopathy', 'ayurvedic', 'ayurveda'] as $keyword) {
            if (strpos($term, $keyword) !== false) {
                $normalized = normalize_category_name($keyword);
                if ($normalized !== '') {
                    $categories[$normalized] = true;
                }
            }
        }

        if (empty($categories)) {
            return ['allopathy', 'homeopathy', 'ayurvedic'];
        }

        return array_keys($categories);
    }
}

if (!function_exists('build_serviceable_locations')) {
    function build_serviceable_locations($conn)
    {
        $sql = "
            SELECT DISTINCT state, city
            FROM (
                SELECT TRIM(state) AS state, TRIM(city) AS city
                FROM doctors
                WHERE status = 'approved'
                  AND state IS NOT NULL AND TRIM(state) != ''
                  AND city IS NOT NULL AND TRIM(city) != ''
                UNION
                SELECT TRIM(state) AS state, TRIM(city) AS city
                FROM clinics
                WHERE status = 'approved'
                  AND state IS NOT NULL AND TRIM(state) != ''
                  AND city IS NOT NULL AND TRIM(city) != ''
            ) t
            ORDER BY state ASC, city ASC
        ";

        $result = mysqli_query($conn, $sql);
        $states = [];
        $cityToState = [];
        $allCities = [];

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $state = trim((string)$row['state']);
                $city = trim((string)$row['city']);
                if ($state === '' || $city === '') {
                    continue;
                }

                if (!isset($states[$state])) {
                    $states[$state] = [];
                }

                if (!in_array($city, $states[$state], true)) {
                    $states[$state][] = $city;
                }

                if (!isset($cityToState[$city])) {
                    $cityToState[$city] = $state;
                }

                if (!in_array($city, $allCities, true)) {
                    $allCities[] = $city;
                }
            }
        }

        foreach ($states as $state => $cities) {
            natcasesort($cities);
            $states[$state] = array_values($cities);
        }

        natcasesort($allCities);
        $allCities = array_values($allCities);

        return [
            'states' => $states,
            'city_to_state' => $cityToState,
            'all_cities' => $allCities
        ];
    }
}
