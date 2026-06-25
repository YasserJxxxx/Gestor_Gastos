describe('Flujo de Gestión de Gastos', () => {
    it('Registra una transacción exitosamente y actualiza la UI', () => {
        // 1. Visitar la página principal
        cy.visit('/');

        // 2. Verificar que la app cargó (Validamos la pestaña y un texto visible)
        cy.title().should('include', 'Gestor de Gastos');
        cy.contains('Saldo total').should('be.visible');

        // 3. Llenar el formulario usando nuestros selectores data-cy
        cy.get('[data-cy="tipo-select"]').select('Gasto');
        cy.get('[data-cy="monto-input"]').type('150.50');

        // 4. Guardar
        cy.get('[data-cy="btn-guardar"]').click();

        // 5. Verificar Reactividad (Mensaje de éxito)
        cy.get('[data-cy="mensaje-alerta"]')
            .should('be.visible')
            .and('contain', 'Transacción registrada correctamente');

        // 6. Verificar que el gasto aparece en el historial
        cy.contains('150.50').should('be.visible');
    });
});