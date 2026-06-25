describe('Flujo de Gestión de Categorías', () => {
    it('Navega, crea una categoría y la lista correctamente', () => {
        // 1. Visitar el dashboard y navegar a categorías
        cy.visit('/');
        cy.get('[data-cy="link-categorias"]').click();

        // 2. Verificar que estamos en la página correcta (Pestaña y texto visible)
        cy.title().should('include', 'Gestor de Categorías');
        cy.contains('Categorías').should('be.visible');
        cy.url().should('include', '/categorias');

        // 3. Crear una nueva categoría
        const nombreAleatorio = 'Suscripciones ' + Math.floor(Math.random() * 1000);
        cy.get('[data-cy="cat-nombre"]').type(nombreAleatorio);
        cy.get('[data-cy="cat-tipo"]').select('Gasto');
        cy.get('[data-cy="cat-btn-guardar"]').click();

        // 4. Verificar mensaje de éxito
        cy.get('[data-cy="cat-mensaje"]')
            .should('be.visible')
            .and('contain', 'Categoría creada exitosamente');

        // 5. Verificar que aparece en la lista inmediatamente
        cy.contains(nombreAleatorio).should('be.visible');
    });
});