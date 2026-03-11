export const getMenuData = () => {
    let MENUS_DATA = [
        {
            title: "Tableau de Bord Personnel",
            key: "etat",
            icon: "fa-solid fa-chart-pie",
            color: "#603CB8",
            childrens: [
                {title: "Etats Quota", key: "etatquota", icon: "fa-solid fa-clipboard-list", route: "statistiques.livraison", key_parent: "etat"},
            ],
        },

        // {
        //     title: "Rapports Projets",
        //     key: "traca",
        //     icon: "fa-solid fa-chart-pie",
        //     color: "#0C8FAD",
        //     childrens: [
        //         {
        //             title: "Traça Soufrages",
        //             key: "tracasoufrage",
        //             icon: "fa-solid fa-clipboard-list",
        //             route: "traca.soufrage", key_parent: "trace"
        //         },
        //     ],
        // },
        // {
        //     title: "Platform de prise en mains",
        //     key: "employee",
        //     icon: "fa-solid fa-user-group",
        //     color: '#1D74A1',
        //     route: ['gestion.plateforme.dashboard.index.admin'],
        //     childrens: [
        //         {title: "Tableau de bord admin", key: "tableau-bord-admin", group: "dashboard", icon: "fa-solid fa-chart-pie", route: "gestion.plateforme.dashboard.index.admin", key_parent: "employee"},
        //     ],
        // },
        //     {
        //     title: "Gestion Logistique",
        //     key: "gestion_logistique",
        //     icon: "fa-solid fa-dolly",
        //     color: '#E64A23',
        //     route: ['article.index'],
        //     childrens: [
        //         {title: "Article", key: "article", icon: "fa-solid fa-box", route: "article.index", key_parent: "gestion_logistique"},
        //     ],
        // },
        // {
        //     title: "Communication & Collaboration",
        //     key: "com",
        //     icon: "fa-solid fa-gears",
        //     color: '#1257B0',
        //     route: "communication.index",
        //     childrens: [
        //         {title: "Discussions", key: "communication", icon: "fa-solid fa-comments", route: "communication.index", key_parent: "com"},
        //     ],
        // },
        // {
        //     title: "Gestion de Projet, Planification & Suivi",
        //     key: "base_de_donnees",
        //     icon: "fa-solid fa-database",
        //     color: '#B91C47',
        //     route: "gestion-projet.index",
        //     childrens: [
        //         {title: "PTBA", key: "ptba", icon: "fa-solid fa-user", route: "gestion-projet.index", key_parent: "base_de_donnees"},

        //     ],
        // },
        // {
        //     title: "Gestion Électronique des Documents (GED)",
        //     key: "dossier",
        //     icon: "fa-solid fa-folder-open",
        //     color: '#029602',
        //     route: "gestion.documents",
        //     childrens: [
        //         {title: "Gestion des Documents", key: "gestion-docs", icon: "fa-solid fa-folder-open", route: "gestion.documents"},
        //     ],
        // },
        {
            title: "Utilisateurs & Sécurité",
            key: "utilisateur",
            icon: "fa-solid fa-keyboard",
            color: '#B400AB',
            route: ['user.gestion.user.index'],
            childrens: [
                {title: "Gestion des utilisateurs", key: "gestion-users", group: "utilisateurs", icon: "fa-solid fa-users", route: "user.gestion.user.index", key_parent: "employee"},
                {title: "Gestion des rôles", key: "gestion-role-user", group: "utilisateurs", icon: "fa-solid fa-pie-chartµ", route: "user.gestion.user.role.index", key_parent: "employee"},
                {title: "Gestion des permissions", key: "gestion-permission-user", group: "utilisateurs", icon: "fa-solid fa-lock", route: "user.gestion.user.permission.index", key_parent: "employee"},    
            ],
        }
    ];

    return MENUS_DATA;
}


// Fonction pour récupérer le parent d’un sous-menu
export const getParentMenu = (route_child) => {
    const menus = getMenuData();
    for (const menu of menus) {
        if (!menu.childrens) continue;
        const child = menu.childrens.find(c => c.route === route_child);
        if (child) return menu;
    }
    return null;
};

// Fonction pour récupérer tous les sous-menus d’un parent
export const getChildrensOfParent = (parentKey) => {
    const menus = getMenuData();
    const parent = menus.find(m => m.key === parentKey);
    return parent?.childrens || [];
};

// Fonction pour récupérer tous les éléments d'un même groupe
export const getMenuItemsByGroup = (parentKey, groupName) => {
    const menus = getMenuData();
    const parent = menus.find(m => m.key === parentKey);
    if (!parent?.childrens) return [];
    
    return parent.childrens.filter(child => child.group === groupName);
};

// Fonction pour trouver le groupe d'un élément de menu
export const getMenuItemGroup = (route) => {
    const menus = getMenuData();
    for (const menu of menus) {
        if (!menu.childrens) continue;
        const child = menu.childrens.find(c => c.route === route);
        if (child) return child.group;
    }
    return null;
};