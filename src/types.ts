export type Role = 'etudiant' | 'professeur' | 'universite';

export interface Departement {
  id: number;
  nom: string;
}

export interface Filiere {
  id: number;
  nom: string;
  departementId: number;
}

export interface Promotion {
  id: number;
  nom: string;
  filiereId: number;
}

export interface Utilisateur {
  id: number;
  nom: string;
  postnom: string;
  prenom: string;
  email: string;
  matricule?: string;
  role: Role;
  departementId?: number;
  filiereId?: number;
  promotionId?: number;
  createdAt: string;
}

export interface Fichier {
  id: number;
  titre: string;
  description: string;
  fichierPdf: string;
  professeurId: number;
  departementId: number;
  filiereId: number;
  promotionId: number;
  createdAt: string;
}

export interface SelectionState {
  departementId: string;
  filiereId: string;
  promotionId: string;
}

export interface PHPFileItem {
  path: string;
  name: string;
  type: 'file' | 'folder';
  children?: PHPFileItem[];
  content?: string;
}
