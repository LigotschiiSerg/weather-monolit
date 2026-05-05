export async function fetchWeatherByCity(cityName) {
    const response = await fetch(`/api/weather?city=${encodeURIComponent(cityName)}`);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Ошибка при загрузке погоды');
    }

    return data;
}

export async function fetchWeatherByCoordinates({ latitude, longitude }) {
    const params = new URLSearchParams({
        latitude: String(latitude),
        longitude: String(longitude),
    });

    const response = await fetch(`/api/weather/by-coordinates?${params.toString()}`);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Ошибка при загрузке погоды по геолокации');
    }

    return data;
}

export async function fetchCitySuggestions(query) {
    const response = await fetch(`/api/cities?query=${encodeURIComponent(query)}`);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Ошибка при загрузке городов');
    }

    return data.results || [];
}


export async function fetchTemperatureMapConfig({ latitude, longitude }) {
    const params = new URLSearchParams({
        latitude: String(latitude),
        longitude: String(longitude),
    });

    const response = await fetch(`/api/maps/temperature-config?${params.toString()}`);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Ошибка при загрузке конфигурации карты');
    }

    return data;
}
