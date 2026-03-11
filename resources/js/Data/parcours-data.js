// Données pour les parcours d'étudiant
export const parcoursSteps = [
  {
    title: 'Comment passer une commande sur votre site ?',
    description: 'Apprenez les étapes essentielles pour passer votre première commande.',
    sections: ['Processus de commande'],
    videoId: 'dQw4w9WgXcQ',
    content: 'Lorem ipsum dolor sit amet consectetur. Tristique feugiat tristique nulla porta lacus. Enim massa congue posuere arcu. Lobortis tellus nulla consectetur blandit enim.'
  },
  {
    title: 'Quels sont les modes de paiement acceptés ?',
    description: 'Découvrez les différentes méthodes de paiement disponibles.',
    sections: ['Modes de paiement'],
    videoId: 'jNQXAC9IVRw',
    content: 'Nous acceptons les cartes bancaires Visa, Mastercard, American Express, les virements bancaires, PayPal et Apple Pay.'
  },
  {
    title: 'Quels sont les délais de livraison ?',
    description: 'Informations sur les délais et options de livraison.',
    sections: ['Délais de livraison'],
    videoId: '2Xc9gXyP2KY',
    content: 'Les délais de livraison standard sont de 5 à 7 jours ouvrables. Nous proposons également une livraison express en 24-48 heures.'
  },
  {
    title: 'Puis-je modifier ou annuler ma commande après validation ?',
    description: 'Comprendre les conditions de modification et d\'annulation.',
    sections: ['Modification et annulation'],
    videoId: 'OPf0YbXqDm0',
    content: 'Les commandes peuvent être modifiées ou annulées dans les 2 heures suivant leur validation.'
  },
  {
    title: 'Comment suivre ma commande en temps réel ?',
    description: 'Accédez au suivi détaillé de votre commande.',
    sections: ['Suivi en temps réel'],
    videoId: 'bQRq6aEjXEU',
    content: 'Un numéro de suivi vous est envoyé par email dès que votre commande est expédiée.'
  },
  {
    title: 'Quels sont vos politiques de retour et de remboursement ?',
    description: 'Politiques complètes concernant les retours et remboursements.',
    sections: ['Retours et remboursements'],
    videoId: '9bZkp7q19f0',
    content: 'Vous disposez de 30 jours pour retourner un produit non utilisé dans son emballage d\'origine.'
  },
];

export const completedItems = {
  1: false,
  2: false,
  3: false
};

export const ressources = [
  {
    id: 1,
    title: 'Documentation Git',
    description: 'Référence officielle complète avec tous les commandes et explications.',
    image: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop',
    icon: 'fa-book',
    gradient: 'from-purple-600 via-purple-500 to-pink-500',
    link: '#',
    colors: {
      dots: ['bg-purple-400', 'bg-purple-300', 'bg-purple-200'],
      text: '!text-purple-600',
      textHover: 'hover:!text-purple-700'
    }
  },
  {
    id: 2,
    title: 'GitHub Guides',
    description: 'Tutoriels pratiques avec des cas réels et exemples concrets.',
    image: 'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?w=500&h=300&fit=crop',
    icon: 'fa-code-branch',
    gradient: 'from-blue-600 via-blue-500 to-cyan-500',
    link: '#',
    colors: {
      dots: ['bg-blue-400', 'bg-blue-300', 'bg-blue-200'],
      text: '!text-blue-600',
      textHover: 'hover:!text-blue-700'
    }
  },
  {
    id: 3,
    title: 'Interactive Tutorial',
    description: 'Apprenez en jouant avec des défis et exercices interactifs.',
    image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=500&h=300&fit=crop',
    icon: 'fa-gamepad',
    gradient: 'from-green-600 via-green-500 to-emerald-500',
    link: '#',
    colors: {
      dots: ['bg-green-400', 'bg-green-300', 'bg-green-200'],
      text: '!text-green-600',
      textHover: 'hover:!text-green-700'
    }
  }
];
