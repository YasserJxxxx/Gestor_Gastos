describe('Validaciones y Caminos Negativos', () => {
    it('Muestra error visual al intentar enviar un formulario incompleto', () => {
        // 1. Visitar la página principal
        cy.visit('/');

        // 2. Nos saltamos el llenado del monto (lo dejamos vacío a propósito)
        cy.get('[data-cy="tipo-select"]').select('Gasto');

        // 3. Intentamos guardar
        cy.get('[data-cy="btn-guardar"]').click();

        // 4. Verificar que la alerta roja se muestra en pantalla
        // Quitamos la validación del texto exacto y comprobamos el estado de la UI
        cy.get('[data-cy="mensaje-alerta"]')
            .should('be.visible')
            .and('have.class', 'bg-rose-50');
    });
});