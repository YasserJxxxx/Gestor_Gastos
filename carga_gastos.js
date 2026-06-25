import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    stages: [
        { duration: '10s', target: 5 }, // Rampa de subida a 5 usuarios
        { duration: '20s', target: 15 }, // Pico de 15 usuarios concurrentes
        { duration: '10s', target: 0 }, // Descenso a 0
    ],
    thresholds: {
        http_req_duration: ['p(95)<800'], // El 95% de las peticiones debe tardar menos de 800ms
        checks: ['rate>0.95'], // El 95% de las validaciones deben ser exitosas
    },
};

export default function() {
    // Simulamos el envío de un Gasto
    const payload = JSON.stringify({
        tipo: 'Gasto',
        monto: 50.50,
        fecha: '2026-06-18',
        nota: 'Prueba de carga masiva',
        categoria_id: 1 // Asumimos que la categoría 1 existe
    });

    const params = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    };

    const res = http.post('http://127.0.0.1:8000/api/transacciones', payload, params);

    check(res, {
        'status es 201 (Creado) o 422 (Validación)': (r) => r.status === 201 || r.status === 422,
    });

    sleep(1); // Pausa de 1 segundo entre iteraciones
}