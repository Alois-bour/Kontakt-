export interface Conseil { href: string; titre: string; resume: string; theme: 'logiciel' | 'site'; /** Date de publication, puis de dernière relecture. */ publie: string; relu?: string }

/** Articles de la rubrique Conseils, du plus récent au plus ancien. */
export const conseils: Conseil[] = [
  { href: '/conseils/pourquoi-logiciel-sur-mesure/', titre: 'Pourquoi choisir un logiciel métier sur mesure ?', resume: 'Les cas où un logiciel du marché suffit, ceux où le sur-mesure se justifie, et ce qu’il vous demande.', publie: '2026-12-23', theme: 'logiciel' },
  { href: '/conseils/cout-logiciel-sur-mesure/', titre: 'Combien coûte un logiciel de gestion sur mesure ?', resume: 'Ce qui fait varier le prix, et une méthode pour estimer votre budget à partir du temps perdu.', publie: '2026-12-23', theme: 'logiciel' },
  { href: '/conseils/remplacer-excel-outil-centralise/', titre: 'Remplacer plusieurs fichiers Excel par un seul outil', resume: 'Reconnaître le moment où les tableurs freinent, choisir la solution et changer sans tout arrêter.', publie: '2026-12-23', theme: 'logiciel' },
  { href: '/conseils/automatiser-gestion-devis/', titre: 'Automatiser la gestion de ses devis', resume: 'Ce qui peut se faire tout seul, ce qui doit rester entre vos mains, et par où commencer.', publie: '2026-12-23', theme: 'logiciel' },
  { href: '/conseils/cout-site-internet-artisan/', titre: 'Combien coûte un site internet pour un artisan ?', resume: 'Les fourchettes publiées par France Num, ce qui fait varier le prix et comment comparer deux devis.', publie: '2026-12-23', theme: 'site' },
];
export const dateLongue = (d: string) => new Date(`${d}T12:00:00Z`).toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
