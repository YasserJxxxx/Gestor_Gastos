describe('Filtros Temporales', () => {
    it('Permite navegar entre meses y actualiza el indicador visual', () => {
        // 1. Visitar la página principal
        cy.visit('/');

        // 2. Guardar el texto del mes actual en una variable de Cypress
        cy.get('[data-cy="mes-display"]').invoke('text').then((mesActualTexto) => {

            // 3. Hacer clic en el botón de "Mes Anterior"
            cy.get('[data-cy="btn-prev-mes"]').click();

            // 4. Verificar que el texto del mes haya cambiado
            cy.get('[data-cy="mes-display"]').should('not.have.text', mesActualTexto);

            // 5. Volver al mes actual haciendo clic en "Mes Siguiente"
            cy.get('[data-cy="btn-next-mes"]').click();

            // 6. Verificar que el texto regresó al valor original
            cy.get('[data-cy="mes-display"]').should('have.text', mesActualTexto);
        });
    });
});