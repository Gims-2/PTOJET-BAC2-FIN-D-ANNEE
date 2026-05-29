/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState, useMemo } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { 
  GraduationCap, 
  BookOpen, 
  FolderPlus, 
  Trash2, 
  Edit3, 
  Eye, 
  Download, 
  Sliders, 
  Users, 
  FolderOpen, 
  Key, 
  UserPlus, 
  LogOut, 
  FileText, 
  ArrowLeft, 
  Search, 
  Copy, 
  Check, 
  ChevronRight, 
  FileCode, 
  Compass, 
  Settings, 
  Layers, 
  Info, 
  Code2, 
  Plus, 
  ExternalLink,
  ChevronDown
} from 'lucide-react';
import { 
  Role, 
  Departement, 
  Filiere, 
  Promotion, 
  Utilisateur, 
  Fichier, 
  PHPFileItem 
} from './types';
import { 
  DEPARTEMENTS_INITIAL, 
  FILIERES_INITIAL, 
  PROMOTIONS_INITIAL, 
  UTILISATEURS_INITIAL, 
  FICHIERS_INITIAL, 
  PHP_EXPORTS 
} from './data';
import { UPLLogo } from './components/UPLLogo';

export default function App() {
  // --- STATE SYSTEM (Simulateur de Base de Données) ---
  const [departements, setDepartements] = useState<Departement[]>(DEPARTEMENTS_INITIAL);
  const [filieres, setFilieres] = useState<Filiere[]>(FILIERES_INITIAL);
  const [promotions, setPromotions] = useState<Promotion[]>(PROMOTIONS_INITIAL);
  const [utilisateurs, setUtilisateurs] = useState<Utilisateur[]>(UTILISATEURS_INITIAL);
  const [fichiers, setFichiers] = useState<Fichier[]>(FICHIERS_INITIAL);

  // --- COUPLAGES INTERACTIFS ---
  const [activeTab, setActiveTab] = useState<'simulator' | 'code-explorer'>('simulator');
  const [currentUser, setCurrentUser] = useState<Utilisateur | null>(null);
  const [currentPage, setCurrentPage] = useState<'login' | 'register-etudiant' | 'register-professeur' | 'dashboard'>('login');
  const [viewerFile, setViewerFile] = useState<Fichier | null>(null);
  
  // Modals / Modifs States
  const [editingFile, setEditingFile] = useState<Fichier | null>(null);
  const [adminActiveSubPage, setAdminActiveSubPage] = useState<'dashboard' | 'departements' | 'filieres' | 'promotions' | 'utilisateurs'>('dashboard');

  // Flash messages Simulation
  const [flashSuccess, setFlashSuccess] = useState<string | null>(null);
  const [flashError, setFlashError] = useState<string | null>(null);

  // --- FORMULAIRES STATES ---
  // Login Form
  const [loginIdentifier, setLoginIdentifier] = useState('');
  const [loginPassword, setLoginPassword] = useState('');
  
  // Register Étudiant Forms (Sélectifs dependantes)
  const [regStudentNom, setRegStudentNom] = useState('');
  const [regStudentPostnom, setRegStudentPostnom] = useState('');
  const [regStudentPrenom, setRegStudentPrenom] = useState('');
  const [regStudentMatricule, setRegStudentMatricule] = useState('');
  const [regStudentEmail, setRegStudentEmail] = useState('');
  const [regStudentDept, setRegStudentDept] = useState('');
  const [regStudentFiliere, setRegStudentFiliere] = useState('');
  const [regStudentPromotion, setRegStudentPromotion] = useState('');
  const [regStudentMdp, setRegStudentMdp] = useState('');
  const [regStudentConfMdp, setRegStudentConfMdp] = useState('');

  // Register Professeur Form
  const [regProfNom, setRegProfNom] = useState('');
  const [regProfPostnom, setRegProfPostnom] = useState('');
  const [regProfPrenom, setRegProfPrenom] = useState('');
  const [regProfEmail, setRegProfEmail] = useState('');
  const [regProfMdp, setRegProfMdp] = useState('');
  const [regProfConfMdp, setRegProfConfMdp] = useState('');

  // Upload/Edit Publication Forms
  const [pubTitre, setPubTitre] = useState('');
  const [pubDesc, setPubDesc] = useState('');
  const [pubDept, setPubDept] = useState('');
  const [pubFiliere, setPubFiliere] = useState('');
  const [pubPromotion, setPubPromotion] = useState('');
  const [pubFileFakeName, setPubFileFakeName] = useState('');

  // Admin CRUD Add Forms
  const [addDeptName, setAddDeptName] = useState('');
  const [addFiliereName, setAddFiliereName] = useState('');
  const [addFiliereDeptId, setAddFiliereDeptId] = useState('');
  const [addPromotionName, setAddPromotionName] = useState('');
  const [addPromotionFiliereId, setAddPromotionFiliereId] = useState('');

  // --- EXPLORATEUR DE CODE STATES ---
  const [selectedPHPFile, setSelectedPHPFile] = useState<string>('README.md');
  const [copiedFile, setCopiedFile] = useState<string | null>(null);

  // --- CORRESPONDANCES ET LISTES DÉPENDANTES (REACTIVE SELECTORS) ---
  const filteredFilieresForRegister = useMemo(() => {
    if (!regStudentDept) return [];
    return filieres.filter(f => f.departementId === parseInt(regStudentDept));
  }, [regStudentDept, filieres]);

  const filteredPromotionsForRegister = useMemo(() => {
    if (!regStudentFiliere) return [];
    return promotions.filter(p => p.filiereId === parseInt(regStudentFiliere));
  }, [regStudentFiliere, promotions]);

  const filteredFilieresForPublish = useMemo(() => {
    if (!pubDept) return [];
    return filieres.filter(f => f.departementId === parseInt(pubDept));
  }, [pubDept, filieres]);

  const filteredPromotionsForPublish = useMemo(() => {
    if (!pubFiliere) return [];
    return promotions.filter(p => p.filiereId === parseInt(pubFiliere));
  }, [pubFiliere, promotions]);

  // Handle Dynamic change of Parent Selects to reset Child Selects
  const handleRegDeptChange = (val: string) => {
    setRegStudentDept(val);
    setRegStudentFiliere('');
    setRegStudentPromotion('');
  };

  const handleRegFiliereChange = (val: string) => {
    setRegStudentFiliere(val);
    setRegStudentPromotion('');
  };

  const handlePubDeptChange = (val: string) => {
    setPubDept(val);
    setPubFiliere('');
    setPubPromotion('');
  };

  const handlePubFiliereChange = (val: string) => {
    setPubFiliere(val);
    setPubPromotion('');
  };

  // --- ACTIONS SIMULEES (MOCK PORTAL FUNCTIONALITIES) ---
  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    setFlashError(null);

    if (!loginIdentifier || !loginPassword) {
      setFlashError('Veuillez remplir tous les champs.');
      return;
    }

    // Authenticate with user mock DB (accept by Email or Matricule for student)
    const user = utilisateurs.find(u => 
      (u.email.toLowerCase() === loginIdentifier.toLowerCase() || 
       u.matricule?.toUpperCase() === loginIdentifier.trim().toUpperCase())
    );

    if (user) {
      // Simulate login success
      setCurrentUser(user);
      setLoginIdentifier('');
      setLoginPassword('');
      setCurrentPage('dashboard');
      setFlashSuccess(`Connexion réussie ! Bienvenue sur l'espace ${user.role}.`);
      setTimeout(() => setFlashSuccess(null), 3500);
    } else {
      setFlashError('Identifiants incorrects ou compte inexistant.');
    }
  };

  const handleLogout = () => {
    setCurrentUser(null);
    setCurrentPage('login');
    setViewerFile(null);
    setEditingFile(null);
    setAdminActiveSubPage('dashboard');
    setFlashSuccess('Déconnexion effectuée.');
    setTimeout(() => setFlashSuccess(null), 3000);
  };

  const handleRegisterEtudiant = (e: React.FormEvent) => {
    e.preventDefault();
    setFlashError(null);

    if (!regStudentNom || !regStudentPostnom || !regStudentPrenom || !regStudentMatricule || 
        !regStudentEmail || !regStudentDept || !regStudentFiliere || !regStudentPromotion || 
        !regStudentMdp || !regStudentConfMdp) {
      setFlashError('Tous les champs sont obligatoires.');
      return;
    }

    if (regStudentMdp !== regStudentConfMdp) {
      setFlashError('Les mots de passe ne correspondent pas.');
      return;
    }

    // Check duplicate
    const exists = utilisateurs.some(u => 
      u.email.toLowerCase() === regStudentEmail.toLowerCase() || 
      u.matricule?.toUpperCase() === regStudentMatricule.toUpperCase()
    );

    if (exists) {
      setFlashError('Un étudiant avec cet email ou ce matricule existe déjà.');
      return;
    }

    const newUser: Utilisateur = {
      id: utilisateurs.length + 1,
      nom: regStudentNom.toUpperCase(),
      postnom: regStudentPostnom.toUpperCase(),
      prenom: regStudentPrenom.charAt(0).toUpperCase() + regStudentPrenom.slice(1).toLowerCase(),
      email: regStudentEmail.toLowerCase(),
      matricule: regStudentMatricule.toUpperCase(),
      role: 'etudiant',
      departementId: parseInt(regStudentDept),
      filiereId: parseInt(regStudentFiliere),
      promotionId: parseInt(regStudentPromotion),
      createdAt: new Date().toISOString()
    };

    setUtilisateurs([...utilisateurs, newUser]);
    setFlashSuccess('Inscription Étudiant validée ! Vous pouvez maintenant vous connecter.');
    
    // Clear form
    setRegStudentNom('');
    setRegStudentPostnom('');
    setRegStudentPrenom('');
    setRegStudentMatricule('');
    setRegStudentEmail('');
    setRegStudentDept('');
    setRegStudentFiliere('');
    setRegStudentPromotion('');
    setRegStudentMdp('');
    setRegStudentConfMdp('');

    setCurrentPage('login');
  };

  const handleRegisterProfesseur = (e: React.FormEvent) => {
    e.preventDefault();
    setFlashError(null);

    if (!regProfNom || !regProfPostnom || !regProfPrenom || !regProfEmail || !regProfMdp || !regProfConfMdp) {
      setFlashError('Tous les champs sont obligatoires.');
      return;
    }

    if (regProfMdp !== regProfConfMdp) {
      setFlashError('Les mots de passe ne correspondent pas.');
      return;
    }

    if (utilisateurs.some(u => u.email.toLowerCase() === regProfEmail.toLowerCase())) {
      setFlashError('Un enseignant avec cette adresse email existe déjà.');
      return;
    }

    const newUser: Utilisateur = {
      id: utilisateurs.length + 1,
      nom: regProfNom.toUpperCase(),
      postnom: regProfPostnom.toUpperCase(),
      prenom: regProfPrenom.charAt(0).toUpperCase() + regProfPrenom.slice(1).toLowerCase(),
      email: regProfEmail.toLowerCase(),
      role: 'professeur',
      createdAt: new Date().toISOString()
    };

    setUtilisateurs([...utilisateurs, newUser]);
    setFlashSuccess('Inscription Professeur validée ! Connectez-vous.');

    setRegProfNom('');
    setRegProfPostnom('');
    setRegProfPrenom('');
    setRegProfEmail('');
    setRegProfMdp('');
    setRegProfConfMdp('');

    setCurrentPage('login');
  };

  // --- CRUD GESTION FICHIERS (UPLOAD SECURISE INTENT) ---
  const handleUploadFile = (e: React.FormEvent) => {
    e.preventDefault();
    setFlashError(null);

    if (!pubTitre || !pubDept || !pubFiliere || !pubPromotion || !pubFileFakeName) {
      setFlashError('Veuillez remplir tous les champs et lister un fichier PDF.');
      return;
    }

    if (!pubFileFakeName.toLowerCase().endsWith('.pdf')) {
      setFlashError('Seuls les fichiers PDF sont acceptés par UPL.');
      return;
    }

    const timestampName = `${Date.now()}_${pubFileFakeName.replace(/[^a-zA-Z0-9_.-]/g, '')}`;

    const newFichier: Fichier = {
      id: fichiers.length + 1,
      titre: pubTitre,
      description: pubDesc || 'Aucune description fournie.',
      fichierPdf: timestampName,
      professeurId: currentUser?.id || 2,
      departementId: parseInt(pubDept),
      filiereId: parseInt(pubFiliere),
      promotionId: parseInt(pubPromotion),
      createdAt: new Date().toISOString()
    };

    setFichiers([newFichier, ...fichiers]);
    setFlashSuccess(`Le document "${pubTitre}" a été publié avec succès !`);
    setTimeout(() => setFlashSuccess(null), 4000);

    // Reset Form
    setPubTitre('');
    setPubDesc('');
    setPubDept('');
    setPubFiliere('');
    setPubPromotion('');
    setPubFileFakeName('');
  };

  const handleEditFile = (f: Fichier) => {
    setEditingFile(f);
    setPubTitre(f.titre);
    setPubDesc(f.description);
    setPubDept(f.departementId.toString());
    setPubFiliere(f.filiereId.toString());
    setPubPromotion(f.promotionId.toString());
    setPubFileFakeName(f.fichierPdf);
  };

  const handleSaveEditedFile = (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingFile) return;

    const updated = fichiers.map(f => {
      if (f.id === editingFile.id) {
        return {
          ...f,
          titre: pubTitre,
          description: pubDesc,
          departementId: parseInt(pubDept),
          filiereId: parseInt(pubFiliere),
          promotionId: parseInt(pubPromotion),
          fichierPdf: pubFileFakeName
        };
      }
      return f;
    });

    setFichiers(updated);
    setFlashSuccess('Modifications apportées avec succès.');
    setTimeout(() => setFlashSuccess(null), 3000);

    // Exit editing
    setEditingFile(null);
    setPubTitre('');
    setPubDesc('');
    setPubDept('');
    setPubFiliere('');
    setPubPromotion('');
    setPubFileFakeName('');
  };

  const handleDeleteFile = (id: number) => {
    if (window.confirm('Supprimer définitivement ce cours PDF ? Cette action est irréversible.')) {
      setFichiers(fichiers.filter(f => f.id !== id));
      setFlashSuccess('Le cours a été supprimé de la base de données et du serveur.');
      setTimeout(() => setFlashSuccess(null), 3000);
    }
  };

  // --- ADMIN STRUCTURAL CRUD ---
  const handleAddDept = (e: React.FormEvent) => {
    e.preventDefault();
    if (!addDeptName.trim()) return;

    if (departements.some(d => d.nom.toUpperCase() === addDeptName.toUpperCase())) {
      alert('Ce département existe déjà.');
      return;
    }

    const newD: Departement = {
      id: departements.length + 1,
      nom: addDeptName.trim().toUpperCase()
    };

    setDepartements([...departements, newD]);
    setAddDeptName('');
    setFlashSuccess(`Département ${newD.nom} créé.`);
    setTimeout(() => setFlashSuccess(null), 3000);
  };

  const handleDeleteDept = (id: number) => {
    if (window.confirm('Voulez-vous supprimer ce département ? Cela pourra perturber les filières attachées.')) {
      setDepartements(departements.filter(d => d.id !== id));
      setFilieres(filieres.filter(f => f.departementId !== id));
    }
  };

  const handleAddFiliere = (e: React.FormEvent) => {
    e.preventDefault();
    if (!addFiliereName.trim() || !addFiliereDeptId) return;

    const newF: Filiere = {
      id: filieres.length + 1,
      nom: addFiliereName.trim(),
      departementId: parseInt(addFiliereDeptId)
    };

    setFilieres([...filieres, newF]);
    setAddFiliereName('');
    setAddFiliereDeptId('');
    setFlashSuccess(`Filière "${newF.nom}" ajoutée.`);
    setTimeout(() => setFlashSuccess(null), 3000);
  };

  const handleDeleteFiliere = (id: number) => {
    if (window.confirm('Supprimer cette filière ainsi que ses promotions associées ?')) {
      setFilieres(filieres.filter(f => f.id !== id));
      setPromotions(promotions.filter(p => p.filiereId !== id));
    }
  };

  const handleAddPromotion = (e: React.FormEvent) => {
    e.preventDefault();
    if (!addPromotionName.trim() || !addPromotionFiliereId) return;

    const newP: Promotion = {
      id: promotions.length + 1,
      nom: addPromotionName.trim().toUpperCase(),
      filiereId: parseInt(addPromotionFiliereId)
    };

    setPromotions([...promotions, newP]);
    setAddPromotionName('');
    setAddPromotionFiliereId('');
    setFlashSuccess(`Promotion "${newP.nom}" créée.`);
    setTimeout(() => setFlashSuccess(null), 3000);
  };

  const handleDeletePromotion = (id: number) => {
    if (window.confirm('Supprimer cette promotion ?')) {
      setPromotions(promotions.filter(p => p.id !== id));
    }
  };

  // Helper resolvers to read string names in React lists
  const getDeptName = (id: number) => departements.find(d => d.id === id)?.nom || 'Inconnu';
  const getFiliereName = (id: number) => filieres.find(f => f.id === id)?.nom || 'Inconnu';
  const getPromotionName = (id: number) => promotions.find(p => p.id === id)?.nom || 'Inconnu';
  const getProfName = (id: number) => {
    const p = utilisateurs.find(u => u.id === id);
    return p ? `${p.prenom} ${p.nom}` : 'Professeur Inconnu';
  };

  // Student specific reactive filter list
  const studentFilteredFiles = useMemo(() => {
    if (!currentUser || currentUser.role !== 'etudiant') return [];
    return fichiers.filter(f => 
      f.departementId === currentUser.departementId && 
      f.filiereId === currentUser.filiereId && 
      f.promotionId === currentUser.promotionId
    );
  }, [currentUser, fichiers]);

  // Professor specific file filter
  const professorOwnFiles = useMemo(() => {
    if (!currentUser) return [];
    return fichiers.filter(f => f.professeurId === currentUser.id);
  }, [currentUser, fichiers]);

  // Copy to clipboard code action
  const handleCopyCode = (content: string) => {
    navigator.clipboard.writeText(content);
    setCopiedFile(selectedPHPFile);
    setTimeout(() => setCopiedFile(null), 2500);
  };

  const activePHPFileContent = useMemo(() => {
    if (selectedPHPFile === 'README.md') {
      return `# Manuel d'Installation UPL ressources
Veuillez vous référer au fichier d'installation officiel généré à la racine (/README.md).
Ce guide complet vous expliquera étape par étape comment configurer MySQL, importer upl_ressources.sql,
et lancer l'application MVC sur XAMPP PHP 8.1.`;
    }
    const file = PHP_EXPORTS.find(f => f.path === selectedPHPFile);
    return file ? file.content : `// Fichier ${selectedPHPFile} introuvable`;
  }, [selectedPHPFile]);

  return (
    <div className="min-h-screen flex flex-col font-sans bg-slate-50 text-slate-900 border-t-4 border-blue-900">
      
      {/* --- HEADER INSTITUTIONNEL --- */}
      <header className="bg-gradient-to-r from-blue-950 to-slate-900 text-white shadow-md border-b-2 border-amber-500">
        <div className="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
          
          <div className="flex items-center gap-3 cursor-pointer" onClick={() => setCurrentPage('login')}>
            <UPLLogo size={46} className="hover:scale-105 transition-all duration-300 drop-shadow-md" />
            <div>
              <h1 className="text-xl font-bold tracking-tight text-white font-display flex items-center gap-1.5 uppercase">
                UPL <span className="text-amber-400 font-medium lowercase italic text-xs normal-case tracking-normal">ressources</span>
              </h1>
              <p className="text-[10px] uppercase text-slate-350 tracking-wider font-mono">Université Protestante de Lubumbashi</p>
            </div>
          </div>

          {/* SÉLECTEUR DE MODE GLOBAL */}
          <div className="bg-slate-800/80 p-1 rounded-full border border-slate-700 flex">
            <button 
              onClick={() => setActiveTab('simulator')}
              className={`px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide transition-all ${activeTab === 'simulator' ? 'bg-amber-500 text-blue-950 shadow-md' : 'text-slate-300 hover:text-white'}`}
            >
              <span className="flex items-center gap-1.5"><Compass className="w-3.5 h-3.5" /> Simulateur Portal Live</span>
            </button>
            <button 
              onClick={() => setActiveTab('code-explorer')}
              className={`px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide transition-all ${activeTab === 'code-explorer' ? 'bg-amber-500 text-blue-950 shadow-md' : 'text-slate-300 hover:text-white'}`}
            >
              <span className="flex items-center gap-1.5"><Code2 className="w-3.5 h-3.5" /> Code Export (XAMPP PHP/MySQL)</span>
            </button>
          </div>

          <div className="flex items-center gap-3">
            {currentUser ? (
              <div className="flex items-center gap-3">
                <div className="text-right hidden sm:block">
                  <p className="text-xs text-slate-400 font-medium">Session Active</p>
                  <p className="text-sm font-bold text-white">{currentUser.prenom} {currentUser.nom}</p>
                </div>
                <span className="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/30">
                  {currentUser.role === 'universite' ? 'Admin / Direction' : currentUser.role}
                </span>
                <button 
                  onClick={handleLogout}
                  className="bg-slate-800 hover:bg-slate-700 text-white rounded-full p-2 border border-slate-700 hover:text-red-400 transition"
                  title="Se Déconnecter"
                >
                  <LogOut className="w-4 h-4" />
                </button>
              </div>
            ) : (
              <div className="text-xs text-slate-400 italic">Portail Live UPL</div>
            )}
          </div>

        </div>
      </header>

      {/* --- BANNIÈRE D'ALERTE --- */}
      <AnimatePresence>
        {flashSuccess && (
          <motion.div 
            initial={{ opacity: 0, y: -20 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -20 }}
            className="bg-emerald-50 border-b border-emerald-200 text-emerald-800 py-2.5 px-4 text-center text-xs font-medium flex items-center justify-center gap-2 shadow-inner"
          >
            <Check className="w-4 h-4 text-emerald-600 shrink-0" />
            {flashSuccess}
          </motion.div>
        )}
        {flashError && (
          <motion.div 
            initial={{ opacity: 0, y: -20 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -20 }}
            className="bg-red-50 border-b border-red-200 text-red-800 py-2.5 px-4 text-center text-xs font-medium flex items-center justify-center gap-2 shadow-inner"
          >
            <span className="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
            {flashError}
          </motion.div>
        )}
      </AnimatePresence>

      <main className="flex-1 max-w-7xl w-full mx-auto p-4 md:py-8 flex flex-col gap-6">

        {activeTab === 'simulator' ? (
          
          /* =========================================================
             SECTION I : SIMULATEUR DE PORTAL LIVE (INTERACTIF)
             ========================================================= */
          <div className="flex-1 flex flex-col gap-6">

            {/* PAGE DE CONNEXION */}
            {currentPage === 'login' && !currentUser && (
              <motion.div 
                initial={{ opacity: 0, scale: 0.95 }}
                animate={{ opacity: 1, scale: 1 }}
                className="max-w-md w-full mx-auto my-6 bg-white shadow-xl rounded-2xl overflow-hidden border border-slate-200"
              >
                <div className="bg-gradient-to-r from-blue-950 to-slate-900 p-8 text-center text-white border-b-4 border-amber-500">
                  <div className="flex items-center justify-center gap-4 mb-3">
                    <UPLLogo size={64} className="drop-shadow-lg" />
                    <div className="h-10 w-px bg-slate-700/80"></div>
                    <GraduationCap className="w-10 h-10 text-amber-400" />
                  </div>
                  <h2 className="text-2xl font-bold font-display">Portail Académique</h2>
                  <p className="text-xs text-slate-400 mt-1">Saisissez vos paramètres de connexion UPL</p>
                </div>

                <form onSubmit={handleLogin} className="p-8 flex flex-col gap-5">
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Email ou Matricule</label>
                    <input 
                      type="text"
                      className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-900 transition bg-slate-50 hover:bg-slate-100/50"
                      placeholder="exemple@upl.edu ou Matricule (ex: 22GL102)"
                      value={loginIdentifier}
                      onChange={(e) => setLoginIdentifier(e.target.value)}
                    />
                    <p className="text-[10px] text-slate-400 mt-1">Comptes test: <span className="font-semibold">admin@upl.edu</span>, <span className="font-semibold font-mono">prof.ilunga@upl.edu</span>, ou <span className="font-semibold font-mono">22GL102</span>. Mot de passe indifférent en simulateur.</p>
                  </div>

                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Mot de passe</label>
                    <input 
                      type="password"
                      className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-900 transition bg-slate-50 hover:bg-slate-100/50"
                      placeholder="••••••••"
                      value={loginPassword}
                      onChange={(e) => setLoginPassword(e.target.value)}
                    />
                  </div>

                  <button 
                    type="submit"
                    className="w-full bg-blue-950 hover:bg-blue-900 text-amber-400 font-semibold py-3 rounded-xl transition shadow-lg text-sm tracking-wide mt-2"
                  >
                    Se connecter à l'espace
                  </button>

                  <div className="relative my-4">
                    <div className="absolute inset-0 flex items-center"><span className="w-full border-t border-slate-250"></span></div>
                    <div className="relative flex justify-center text-[11px] uppercase"><span className="px-3 bg-white text-slate-400 font-semibold tracking-wider">Nouveau Compte ?</span></div>
                  </div>

                  <div className="grid grid-cols-2 gap-3 text-center">
                    <button 
                      type="button"
                      onClick={() => setCurrentPage('register-etudiant')}
                      className="px-4 py-2 bg-slate-100 hover:bg-blue-50 hover:text-blue-950 border border-slate-200 text-slate-700 font-medium text-xs rounded-xl transition"
                    >
                      Étudiant
                    </button>
                    <button 
                      type="button"
                      onClick={() => setCurrentPage('register-professeur')}
                      className="px-4 py-2 bg-slate-100 hover:bg-emerald-50 hover:text-emerald-950 border border-slate-200 text-slate-700 font-medium text-xs rounded-xl transition"
                    >
                      Enseignant
                    </button>
                  </div>
                </form>
              </motion.div>
            )}

            {/* REGISTER ÉTUDIANT */}
            {currentPage === 'register-etudiant' && (
              <motion.div 
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                className="max-w-xl w-full mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-slate-200"
              >
                <div className="bg-blue-900 p-6 text-white flex items-center justify-between border-b-2 border-amber-500">
                  <div className="flex items-center gap-3">
                    <Compass className="w-10 h-10 text-amber-400 shrink-0" />
                    <div>
                      <h3 className="font-bold text-lg font-display">Inscription En tant qu'Étudiant</h3>
                      <p className="text-xs text-blue-200 mt-0.5">Sélecteur de Filière & Promotion Dépendant</p>
                    </div>
                  </div>
                  <button 
                    onClick={() => setCurrentPage('login')}
                    className="text-white bg-white/10 p-2 rounded-xl text-xs hover:bg-white/25 transition"
                  >
                    Se connecter
                  </button>
                </div>

                <form onSubmit={handleRegisterEtudiant} className="p-6 md:p-8 flex flex-col gap-5">
                  
                  <div className="border-b pb-1">
                    <h5 className="text-xs font-bold uppercase tracking-wider text-blue-900">1. Renseignements Personnels</h5>
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Nom *</label>
                      <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="MBUYI" required value={regStudentNom} onChange={(e) => setRegStudentNom(e.target.value)} />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Postnom *</label>
                      <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="TSHILOMBO" required value={regStudentPostnom} onChange={(e) => setRegStudentPostnom(e.target.value)} />
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Prénom *</label>
                      <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="Félix" required value={regStudentPrenom} onChange={(e) => setRegStudentPrenom(e.target.value)} />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Matricule *</label>
                      <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm font-mono text-uppercase" placeholder="22GL102" required value={regStudentMatricule} onChange={(e) => setRegStudentMatricule(e.target.value)} />
                    </div>
                  </div>

                  <div className="border-b pb-1 mt-2">
                    <h5 className="text-xs font-bold uppercase tracking-wider text-blue-900">2. Affectation Cursus Universitaire (UPL Dépendant)</h5>
                  </div>

                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Département *</label>
                    <select 
                      className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50 focus:bg-white"
                      required
                      value={regStudentDept}
                      onChange={(e) => handleRegDeptChange(e.target.value)}
                    >
                      <option value="">-- Sélectionner un Département --</option>
                      {departements.map(d => (
                        <option key={d.id} value={d.id}>{d.nom}</option>
                      ))}
                    </select>
                  </div>

                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">
                        Filière * <span className="text-[10px] font-normal text-slate-400 italic">(Dépendant du Dept.)</span>
                      </label>
                      <select 
                        className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50 disabled:opacity-50"
                        required
                        disabled={!regStudentDept}
                        value={regStudentFiliere}
                        onChange={(e) => handleRegFiliereChange(e.target.value)}
                      >
                        <option value="">-- Choisir Filière --</option>
                        {filteredFilieresForRegister.map(f => (
                          <option key={f.id} value={f.id}>{f.nom}</option>
                        ))}
                      </select>
                    </div>

                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">
                        Promotion * <span className="text-[10px] font-normal text-slate-400 italic">(Dépendant de la Filière)</span>
                      </label>
                      <select 
                        className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50 disabled:opacity-50"
                        required
                        disabled={!regStudentFiliere}
                        value={regStudentPromotion}
                        onChange={(e) => setRegStudentPromotion(e.target.value)}
                      >
                        <option value="">-- Choisir Promotion --</option>
                        {filteredPromotionsForRegister.map(p => (
                          <option key={p.id} value={p.id}>{p.nom}</option>
                        ))}
                      </select>
                    </div>
                  </div>

                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Adresse Email Universitaire *</label>
                    <input type="email" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="etudiant.gl@upl.edu" required value={regStudentEmail} onChange={(e) => setRegStudentEmail(e.target.value)} />
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Mot de passe *</label>
                      <input type="password" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="••••••" required value={regStudentMdp} onChange={(e) => setRegStudentMdp(e.target.value)} />
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-slate-500 mb-1">Confirmer mot de passe *</label>
                      <input type="password" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="••••••" required value={regStudentConfMdp} onChange={(e) => setRegStudentConfMdp(e.target.value)} />
                    </div>
                  </div>

                  <button 
                    type="submit"
                    className="w-full bg-blue-900 hover:bg-blue-850 text-white font-semibold py-3 rounded-xl text-sm mt-3"
                  >
                    S'inscrire comme Étudiant UPL
                  </button>
                </form>
              </motion.div>
            )}

            {/* REGISTER PROFESSEUR */}
            {currentPage === 'register-professeur' && (
              <motion.div 
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                className="max-w-md w-full mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-slate-200"
              >
                <div className="bg-emerald-800 p-6 text-white flex items-center justify-between border-b-2 border-amber-500">
                  <div className="flex items-center gap-3">
                    <UserPlus className="w-8 h-8 text-amber-400 shrink-0" />
                    <div>
                      <h3 className="font-bold text-lg font-display">Inscription Enseignant</h3>
                      <p className="text-xs text-emerald-200 mt-0.5">Espace Enseignant UPL</p>
                    </div>
                  </div>
                  <button 
                    onClick={() => setCurrentPage('login')}
                    className="text-white bg-white/10 p-2 rounded-xl text-xs hover:bg-white/20 transition"
                  >
                    Connexion
                  </button>
                </div>

                <form onSubmit={handleRegisterProfesseur} className="p-6 flex flex-col gap-4">
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Nom d'Enseignant *</label>
                    <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="ILUNGA" required value={regProfNom} onChange={(e) => setRegProfNom(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Postnom *</label>
                    <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="MUTEBA" required value={regProfPostnom} onChange={(e) => setRegProfPostnom(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Prénom *</label>
                    <input type="text" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="Pierre" required value={regProfPrenom} onChange={(e) => setRegProfPrenom(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Email Académique *</label>
                    <input type="email" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="prof.ilunga@upl.edu" required value={regProfEmail} onChange={(e) => setRegProfEmail(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Mot De Passe *</label>
                    <input type="password" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="••••••" required value={regProfMdp} onChange={(e) => setRegProfMdp(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-slate-500 mb-1">Confirmer mot de passe *</label>
                    <input type="password" className="w-full px-3 py-2 border rounded-xl text-sm" placeholder="••••••" required value={regProfConfMdp} onChange={(e) => setRegProfConfMdp(e.target.value)} />
                  </div>
                  <button 
                    type="submit"
                    className="w-full bg-emerald-800 hover:bg-emerald-755 text-white font-semibold py-2.5 rounded-xl text-sm mt-3"
                  >
                    S'inscrire comme Enseignant
                  </button>
                </form>
              </motion.div>
            )}

            {/* INTERFACES DASHBOARDS APPRÈS CONNEXION */}
            {currentPage === 'dashboard' && currentUser && (
              <div className="flex flex-col gap-6">
                
                {/* --- MOCK PROFILE CARD --- */}
                <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                  <div className="flex items-center gap-4">
                    <div className="w-12 h-12 rounded-full bg-blue-900/10 text-blue-950 font-bold text-lg flex items-center justify-center border border-blue-900/20 shadow-inner">
                      {currentUser.prenom[0]}{currentUser.nom[0]}
                    </div>
                    <div>
                      <div className="flex items-center gap-2">
                        <h4 className="text-base font-bold text-slate-900 leading-tight">{currentUser.prenom} {currentUser.nom}</h4>
                        <span className="px-2 py-0.5 rounded text-[9px] bg-slate-100 font-bold border border-slate-200 uppercase text-slate-600">
                          ID: {currentUser.id}
                        </span>
                      </div>
                      <p className="text-xs text-slate-400 mt-0.5">Rôle: <strong className="text-slate-600 capitalize">{currentUser.role === 'universite' ? 'Université (Admin)' : currentUser.role}</strong> ({currentUser.email})</p>
                    </div>
                  </div>

                  {currentUser.role === 'etudiant' && (
                    <div className="bg-slate-50 px-4 py-2 border rounded-xl text-xs flex flex-col gap-1">
                      <p className="text-slate-400 font-semibold uppercase text-[9px]">Validation UPL Cursus</p>
                      <p className="text-slate-700 font-bold">Classe: <span className="text-blue-900 font-display text-sm">{getPromotionName(currentUser.promotionId!)}</span></p>
                      <p className="text-slate-500">{getDeptName(currentUser.departementId!)} &bull; {getFiliereName(currentUser.filiereId!)}</p>
                    </div>
                  )}

                  {currentUser.role === 'universite' && (
                    <div className="flex flex-wrap gap-2">
                      <button 
                        onClick={() => setAdminActiveSubPage('dashboard')}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold ${adminActiveSubPage === 'dashboard' ? 'bg-blue-950 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'}`}
                      >
                        Vidéos & PDF
                      </button>
                      <button 
                        onClick={() => setAdminActiveSubPage('departements')}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold ${adminActiveSubPage === 'departements' ? 'bg-blue-950 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'}`}
                      >
                        Départements
                      </button>
                      <button 
                        onClick={() => setAdminActiveSubPage('filieres')}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold ${adminActiveSubPage === 'filieres' ? 'bg-blue-950 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'}`}
                      >
                        Filières
                      </button>
                      <button 
                        onClick={() => setAdminActiveSubPage('promotions')}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold ${adminActiveSubPage === 'promotions' ? 'bg-blue-950 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'}`}
                      >
                        Promotions
                      </button>
                      <button 
                        onClick={() => setAdminActiveSubPage('utilisateurs')}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold ${adminActiveSubPage === 'utilisateurs' ? 'bg-blue-950 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'}`}
                      >
                        Utilisateurs ({utilisateurs.length})
                      </button>
                    </div>
                  )}
                </div>

                {/* --- 1. MOCK DASHBOARD ÉTUDIANT --- */}
                {currentUser.role === 'etudiant' && (
                  <div className="grid grid-cols-1 gap-6">
                    <div className="flex items-center justify-between border-b pb-2">
                      <h3 className="font-display font-bold text-lg text-blue-950 flex items-center gap-2">
                        <BookOpen className="w-5 h-5 text-amber-500" /> Cours filtrés pour votre promotion ({currentUser.matricule})
                      </h3>
                      <p className="text-xs text-slate-400 font-mono">Département: <span className="font-semibold">{getDeptName(currentUser.departementId!)}</span></p>
                    </div>

                    {studentFilteredFiles.length === 0 ? (
                      <div className="bg-white rounded-2xl shadow-sm border p-12 text-center text-slate-400">
                        <FolderOpen className="w-16 h-16 text-slate-300 mx-auto mb-4" />
                        <h4 className="font-semibold text-slate-700 text-base">Aucun cours disponible pour le moment</h4>
                        <p className="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Vos professeurs n'ont pas encore publié de documents ciblant spécifiquement la classe <strong>{getPromotionName(currentUser.promotionId!)}</strong>.</p>
                      </div>
                    ) : (
                      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {studentFilteredFiles.map(f => (
                          <motion.div 
                            key={f.id}
                            initial={{ opacity: 0, y: 10 }}
                            animate={{ opacity: 1, y: 0 }}
                            className="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-200 overflow-hidden flex flex-col justify-between"
                          >
                            <div className="p-5">
                              <span className="inline-block px-2 py-0.5 rounded text-[10px] bg-red-50 text-red-600 border border-red-200/50 font-semibold mb-3">
                                Format PDF
                              </span>
                              <h4 className="font-bold text-slate-900 text-base leading-snug hover:text-blue-900 transition cursor-pointer" onClick={() => setViewerFile(f)}>
                                {f.titre}
                              </h4>
                              <p className="text-xs text-slate-500 leading-relaxed mt-2 line-clamp-3">
                                {f.description}
                              </p>
                            </div>

                            <div className="px-5 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col gap-3">
                              <div className="flex items-center justify-between text-[11px] text-slate-400">
                                <span>Par: <strong>{getProfName(f.professeurId)}</strong></span>
                                <span>{new Date(f.createdAt).toLocaleDateString('fr-FR')}</span>
                              </div>

                              <div className="grid grid-cols-2 gap-2 mt-1">
                                <button 
                                  onClick={() => setViewerFile(f)}
                                  className="flex items-center justify-center gap-1.5 px-3 py-1.8 border rounded-lg text-xs font-semibold text-slate-700 hover:bg-white transition"
                                >
                                  <Eye className="w-3.5 h-3.5" /> Lire en ligne
                                </button>
                                <a 
                                  href="#"
                                  onClick={(e) => { e.preventDefault(); alert(`Téléchargement sécurisé simulé du document "${f.titre}" sous le nom "${f.fichierPdf}".`); }}
                                  className="flex items-center justify-center gap-1.5 px-3 py-1.8 bg-blue-950 text-amber-400 hover:bg-blue-900 rounded-lg text-xs font-semibold transition text-center"
                                >
                                  <Download className="w-3.5 h-3.5" /> Télécharger
                                </a>
                              </div>
                            </div>
                          </motion.div>
                        ))}
                      </div>
                    )}
                  </div>
                )}

                {/* --- 2. MOCK DASHBOARD PROFESSEUR --- */}
                {currentUser.role === 'professeur' && (
                  <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    
                    {/* Colonne gauche : Upload de Fichier */}
                    <div className="lg:col-span-5 flex flex-col gap-6">
                      <div className="bg-white p-6 rounded-2xl border border-slate-250 shadow-sm">
                        <div className="flex items-center gap-2 border-b pb-3 mb-4">
                          <FolderPlus className="w-5 h-5 text-emerald-600" />
                          <h4 className="font-bold text-slate-900 text-base">
                            {editingFile ? 'Modifier le Document' : 'Partager un document PDF'}
                          </h4>
                        </div>

                        <form onSubmit={editingFile ? handleSaveEditedFile : handleUploadFile} className="flex flex-col gap-4">
                          <div>
                            <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Titre de la Publication *</label>
                            <input 
                              type="text"
                              className="w-full px-3 py-2 border rounded-xl text-sm"
                              placeholder="Ex: Programmation Web Avancée"
                              required
                              value={pubTitre}
                              onChange={(e) => setPubTitre(e.target.value)}
                            />
                          </div>

                          <div>
                            <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Description</label>
                            <textarea 
                              className="w-full px-3 py-2 border rounded-xl text-sm"
                              placeholder="Indiquez brièvement le plan ou les objectifs pédagogiques..."
                              rows={2}
                              value={pubDesc}
                              onChange={(e) => setPubDesc(e.target.value)}
                            />
                          </div>

                          <div>
                            <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Département Cible *</label>
                            <select 
                              className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50 focus:bg-white"
                              required
                              value={pubDept}
                              onChange={(e) => handlePubDeptChange(e.target.value)}
                            >
                              <option value="">-- Sélectionner Département --</option>
                              {departements.map(d => (
                                <option key={d.id} value={d.id}>{d.nom}</option>
                              ))}
                            </select>
                          </div>

                          <div className="grid grid-cols-2 gap-3">
                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Filière Cible *</label>
                              <select 
                                className="w-full px-3 py-1.8 border rounded-xl text-xs bg-slate-50 disabled:opacity-55"
                                required
                                disabled={!pubDept}
                                value={pubFiliere}
                                onChange={(e) => handlePubFiliereChange(e.target.value)}
                              >
                                <option value="">-- Filière --</option>
                                {filteredFilieresForPublish.map(f => (
                                  <option key={f.id} value={f.id}>{f.nom}</option>
                                ))}
                              </select>
                            </div>

                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Promotion Cible *</label>
                              <select 
                                className="w-full px-3 py-1.8 border rounded-xl text-xs bg-slate-50 disabled:opacity-55"
                                required
                                disabled={!pubFiliere}
                                value={pubPromotion}
                                onChange={(e) => setPubPromotion(e.target.value)}
                              >
                                <option value="">-- Promotion --</option>
                                {filteredPromotionsForPublish.map(p => (
                                  <option key={p.id} value={p.id}>{p.nom}</option>
                                ))}
                              </select>
                            </div>
                          </div>

                          <div>
                            <label className="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Fichier PDF lié *</label>
                            <input 
                              type="text"
                              className="w-full px-3 py-2 border rounded-xl text-sm font-mono text-xs text-slate-705"
                              placeholder="Ex: architecture_cours_upl.pdf"
                              required
                              value={pubFileFakeName}
                              onChange={(e) => setPubFileFakeName(e.target.value)}
                            />
                            <p className="text-[10px] text-slate-400 mt-1">Le simulateur vérifie l'extension .pdf</p>
                          </div>

                          <div className="grid grid-cols-2 gap-2 mt-2">
                            {editingFile && (
                              <button 
                                type="button" 
                                onClick={() => {
                                  setEditingFile(null);
                                  setPubTitre('');
                                  setPubDesc('');
                                  setPubFileFakeName('');
                                }}
                                className="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-xs font-semibold"
                              >
                                Annuler
                              </button>
                            )}
                            <button 
                              type="submit"
                              className={`py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wide text-white ${editingFile ? 'bg-amber-500 hover:bg-amber-600 col-span-1' : 'bg-emerald-800 hover:bg-emerald-700 col-span-2'}`}
                            >
                              {editingFile ? 'Enregistrer modifs' : 'Partager PDF avec UPL'}
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>

                    {/* Liste des cours publiés par l'enseignant */}
                    <div className="lg:col-span-7 flex flex-col gap-4">
                      <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-full">
                        <div className="flex items-center justify-between border-b pb-3 mb-4">
                          <h4 className="font-bold text-slate-900 text-base flex items-center gap-2">
                            <BookOpen className="w-5 h-5 text-amber-500" /> Vos cours publiés ({professorOwnFiles.length})
                          </h4>
                          <span className="text-[10px] text-slate-400 font-mono">Dépôt PDF UPL</span>
                        </div>

                        {professorOwnFiles.length === 0 ? (
                          <div className="text-center py-12 text-slate-400">
                            <FolderOpen className="w-12 h-12 text-slate-300 mx-auto mb-3" />
                            <p className="text-sm font-medium">Aucun document partagé à ce jour.</p>
                            <p className="text-xs text-slate-400 mt-0.5">Renseignez le formulaire de gauche.</p>
                          </div>
                        ) : (
                          <div className="flex flex-col gap-3">
                            {professorOwnFiles.map(f => (
                              <div key={f.id} className="p-4 rounded-xl border border-slate-200 hover:bg-slate-50/70 transition flex items-center justify-between gap-4">
                                <div className="flex items-start gap-3">
                                  <div className="bg-red-50 text-red-600 p-2 rounded-lg mt-0.5">
                                    <FileText className="w-5 h-5" />
                                  </div>
                                  <div className="overflow-hidden">
                                    <h5 className="font-bold text-slate-900 text-sm truncate max-w-sm" title={f.titre}>{f.titre}</h5>
                                    <p className="text-[11px] text-slate-400 truncate max-w-sm mt-0.5">{f.description}</p>
                                    <div className="flex flex-wrap gap-2 mt-1.5 Items-center">
                                      <span className="px-1.5 py-0.5 bg-blue-50 text-blue-900 border border-blue-100 rounded text-[9px] font-bold">
                                        {getPromotionName(f.promotionId)} ({getFiliereName(f.filiereId)})
                                      </span>
                                      <span className="text-[10px] text-slate-400">
                                        Cible: {getDeptName(f.departementId)}
                                      </span>
                                    </div>
                                  </div>
                                </div>

                                <div className="flex items-center gap-1 shrink-0">
                                  <button onClick={() => setViewerFile(f)} className="p-1.5 rounded-lg border bg-white hover:bg-slate-50 text-slate-600" title="Lire en ligne">
                                    <Eye className="w-3.5 h-3.5" />
                                  </button>
                                  <button onClick={() => handleEditFile(f)} className="p-1.5 rounded-lg border bg-white hover:bg-slate-50 text-amber-600" title="Modifier">
                                    <Edit3 className="w-3.5 h-3.5" />
                                  </button>
                                  <button onClick={() => handleDeleteFile(f)} className="p-1.5 rounded-lg border bg-white hover:bg-slate-50 text-red-600" title="Supprimer">
                                    <Trash2 className="w-3.5 h-3.5" />
                                  </button>
                                </div>
                              </div>
                            ))}
                          </div>
                        )}
                      </div>
                    </div>

                  </div>
                )}

                {/* --- 3. MOCK UNIVERSITÉ ADMIN --- */}
                {currentUser.role === 'universite' && (
                  <div className="flex flex-col gap-6">
                    
                    {/* STATS ANALYTICS BANNER */}
                    {adminActiveSubPage === 'dashboard' && (
                      <div className="grid grid-cols-1 md:grid-cols-12 gap-6">
                        
                        <div className="md:col-span-12 flex flex-col gap-4">
                          <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col gap-4">
                            <div className="flex items-center justify-between border-b pb-3">
                              <h4 className="font-bold text-slate-900 text-base flex items-center gap-2">
                                <Sliders className="w-5 h-5 text-amber-500" /> Modération Académique Universelle (UPL Admin)
                              </h4>
                              <span className="text-[11px] px-2 py-0.5 bg-red-100 text-red-850 rounded font-bold font-mono">Modérateur en chef</span>
                            </div>

                            <div className="table-responsive select-none">
                              <table className="w-full text-left text-xs border-collapse">
                                <thead>
                                  <tr className="bg-slate-100/80 border-b border-slate-200 text-slate-500 font-semibold">
                                    <th className="p-3">Cours PDF</th>
                                    <th className="p-3">Auteur (Enseignant)</th>
                                    <th className="p-3">Destinataires Classe</th>
                                    <th className="p-3 text-right">Actions Modérateur</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  {fichiers.map(f => (
                                    <tr key={f.id} className="border-b border-slate-150 hover:bg-slate-50/50">
                                      <td className="p-3">
                                        <div className="flex items-center gap-3">
                                          <div className="text-red-600 bg-red-50 p-2 rounded-lg"><FileText className="w-4 h-4" /></div>
                                          <div>
                                            <p className="font-bold text-slate-900 mb-0.5">{f.titre}</p>
                                            <p className="text-[10px] text-slate-400 font-mono italic max-w-xs truncate">{f.fichierPdf}</p>
                                          </div>
                                        </div>
                                      </td>
                                      <td className="p-3 font-semibold text-slate-600">
                                        PR. {getProfName(f.professeurId)}
                                      </td>
                                      <td className="p-3">
                                        <span className="px-2 py-0.5 bg-blue-50 text-blue-900 text-[10px] font-bold border border-blue-100 rounded">
                                          {getPromotionName(f.promotionId)}
                                        </span>
                                        <span className="block text-[10px] text-slate-400 mt-0.5">{getDeptName(f.departementId)}</span>
                                      </td>
                                      <td className="p-3 text-right">
                                        <div className="inline-flex gap-1">
                                          <button onClick={() => setViewerFile(f)} className="p-1 px-2.5 rounded border hover:bg-slate-100 text-slate-600 font-semibold text-[10px]" title="Lire">
                                            Visualiser
                                          </button>
                                          <button onClick={() => handleEditFile(f)} className="p-1 px-2.5 rounded border hover:bg-amber-100 hover:text-amber-800 text-amber-600 font-semibold text-[10px]">
                                            Modifier
                                          </button>
                                          <button onClick={() => {
                                            if (window.confirm("Bannir et supprimer ce document de l'UPL ?")) {
                                              setFichiers(fichiers.filter(x => x.id !== f.id));
                                            }
                                          }} className="p-1 px-2.5 rounded border hover:bg-red-100 hover:text-red-850 text-red-600 font-semibold text-[10px]">
                                            Bannir
                                          </button>
                                        </div>
                                      </td>
                                    </tr>
                                  ))}
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>

                      </div>
                    )}

                    {/* ACTIONS SUBPAGES ADMIN */}
                    {adminActiveSubPage === 'departements' && (
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4 flex items-center gap-2"><Plus className="w-4 h-4 text-blue-900" /> Ajouter un Département</h4>
                          <form onSubmit={handleAddDept} className="flex gap-2">
                            <input 
                              type="text"
                              className="flex-1 px-3 py-2 border rounded-xl text-sm text-uppercase"
                              placeholder="FSI (Droit, Polytechnique...)"
                              required
                              value={addDeptName}
                              onChange={(e) => setAddDeptName(e.target.value)}
                            />
                            <button type="submit" className="px-4 py-2 bg-blue-950 text-white hover:bg-blue-900 rounded-xl text-xs font-bold shrink-0">Créer</button>
                          </form>
                        </div>

                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4">Départements Existants ({departements.length})</h4>
                          <div className="flex flex-col gap-2">
                            {departements.map(d => (
                              <div key={d.id} className="p-3 border rounded-xl flex items-center justify-between hover:bg-slate-50 font-semibold text-xs text-slate-800">
                                <span>{d.nom} <span className="text-slate-400 font-normal font-mono">(ID: {d.id})</span></span>
                                <button onClick={() => handleDeleteDept(d.id)} className="text-red-600 hover:bg-red-50 p-1.5 rounded-lg border">
                                  <Trash2 className="w-3.5 h-3.5" />
                                </button>
                              </div>
                            ))}
                          </div>
                        </div>

                      </div>
                    )}

                    {adminActiveSubPage === 'filieres' && (
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4">Créer une Filière Parentée</h4>
                          <form onSubmit={handleAddFiliere} className="flex flex-col gap-3">
                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 mb-1">Département d'attachement</label>
                              <select 
                                className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50"
                                required
                                value={addFiliereDeptId}
                                onChange={(e) => setAddFiliereDeptId(e.target.value)}
                              >
                                <option value="">-- Choisir Département --</option>
                                {departements.map(d => (
                                  <option key={d.id} value={d.id}>{d.nom}</option>
                                ))}
                              </select>
                            </div>
                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 mb-1">Nom de la Filière / Option</label>
                              <input 
                                type="text"
                                className="w-full px-3 py-2 border rounded-xl text-sm"
                                placeholder="Génie Civil"
                                required
                                value={addFiliereName}
                                onChange={(e) => setAddFiliereName(e.target.value)}
                              />
                            </div>
                            <button type="submit" className="w-full bg-blue-955 text-white bg-blue-900 rounded-xl py-2 text-xs font-bold">Ajouter option de filière</button>
                          </form>
                        </div>

                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4">Structure des Filières ({filieres.length})</h4>
                          <div className="flex flex-col gap-2 max-h-80 overflow-y-auto pr-1">
                            {filieres.map(f => (
                              <div key={f.id} className="p-3 border rounded-xl flex items-center justify-between hover:bg-slate-50 text-xs">
                                <div>
                                  <strong className="text-slate-800">{f.nom}</strong>
                                  <p className="text-[10px] text-slate-400 mt-0.5 font-semibold uppercase">Département: {getDeptName(f.departementId)}</p>
                                </div>
                                <button onClick={() => handleDeleteFiliere(f.id)} className="text-red-650 text-red-600 hover:bg-red-50 p-1.5 rounded-lg border">
                                  <Trash2 className="w-3.5 h-3.5" />
                                </button>
                              </div>
                            ))}
                          </div>
                        </div>

                      </div>
                    )}

                    {adminActiveSubPage === 'promotions' && (
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4">Définir une Promotion</h4>
                          <form onSubmit={handleAddPromotion} className="flex flex-col gap-3">
                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 mb-1">Filière parente</label>
                              <select 
                                className="w-full px-3 py-2 border rounded-xl text-sm bg-slate-50"
                                required
                                value={addPromotionFiliereId}
                                onChange={(e) => setAddPromotionFiliereId(e.target.value)}
                              >
                                <option value="">-- Choisir Filière d'appartenance --</option>
                                {filieres.map(f => (
                                  <option key={f.id} value={f.id}>{f.nom} / {getDeptName(f.departementId)}</option>
                                ))}
                              </select>
                            </div>
                            <div>
                              <label className="block text-[11px] font-bold text-slate-500 mb-1">Nom promotionnel d'étude</label>
                              <input 
                                type="text"
                                className="w-full px-3 py-2 border rounded-xl text-sm"
                                placeholder="L2 Génie Civil"
                                required
                                value={addPromotionName}
                                onChange={(e) => setAddPromotionName(e.target.value)}
                              />
                            </div>
                            <button type="submit" className="w-full bg-blue-900 text-white p-2.5 rounded-xl text-xs font-bold">Créer Promotion UPL</button>
                          </form>
                        </div>

                        <div className="bg-white p-6 rounded-2xl border border-slate-200">
                          <h4 className="font-bold text-slate-900 text-base mb-4">Promotions Actives ({promotions.length})</h4>
                          <div className="flex flex-col gap-2 max-h-80 overflow-y-auto pr-1">
                            {promotions.map(p => (
                              <div key={p.id} className="p-3 border rounded-xl flex items-center justify-between text-xs hover:bg-slate-50">
                                <div>
                                  <strong className="text-slate-800 tracking-tight">{p.nom}</strong>
                                  <p className="text-[10px] text-slate-400 mt-0.5">Filière: {getFiliereName(p.filiereId)}</p>
                                </div>
                                <button onClick={() => handleDeletePromotion(p.id)} className="text-red-650 text-red-600 hover:bg-red-50 p-1.5 rounded-lg border">
                                  <Trash2 className="w-3.5 h-3.5" />
                                </button>
                              </div>
                            ))}
                          </div>
                        </div>

                      </div>
                    )}

                    {adminActiveSubPage === 'utilisateurs' && (
                      <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div className="flex items-center justify-between border-b pb-3 mb-4">
                          <h4 className="font-bold text-slate-900 text-base flex items-center gap-2">
                            <Users className="w-5 h-5 text-amber-500" /> Annuaire des Utilisateurs Inscrits ({utilisateurs.length})
                          </h4>
                          <span className="text-[10px] text-slate-400 font-mono">UPL Database</span>
                        </div>

                        <div className="table-responsive">
                          <table className="w-full text-left text-xs border-collapse">
                            <thead>
                              <tr className="bg-slate-50 border-b font-semibold text-slate-500">
                                <th className="p-3">Matricule</th>
                                <th className="p-3">Nom Complet</th>
                                <th className="p-3">Email</th>
                                <th className="p-3">Rôle / Statut</th>
                                <th className="p-3">Affectation Académique</th>
                              </tr>
                            </thead>
                            <tbody>
                              {utilisateurs.map(u => (
                                <tr key={u.id} className="border-b hover:bg-slate-50/50">
                                  <td className="p-3">
                                    {u.matricule ? (
                                      <span className="font-mono font-bold bg-blue-50 text-blue-900/90 px-2 py-0.5 border rounded">
                                        {u.matricule}
                                      </span>
                                    ) : (
                                      <span className="text-slate-400 italic font-medium">N/A</span>
                                    )}
                                  </td>
                                  <td className="p-3 font-bold text-slate-900">
                                    {u.nom} {u.postnom} <span className="font-medium text-slate-500 font-sans block">{u.prenom}</span>
                                  </td>
                                  <td className="p-3 text-blue-900 select-all font-medium">{u.email}</td>
                                  <td className="p-3 leading-none">
                                    <span className={`px-2 py-1 rounded-[4px] text-[9px] font-bold uppercase ${u.role === 'etudiant' ? 'bg-sky-50 text-sky-700 border border-sky-100' : u.role === 'professeur' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-red-50 text-red-700 border border-red-100'}`}>
                                      {u.role}
                                    </span>
                                  </td>
                                  <td className="p-3">
                                    {u.role === 'etudiant' ? (
                                      <div>
                                        <p className="font-semibold text-slate-700 mb-0.5">{getPromotionName(u.promotionId!)}</p>
                                        <p className="text-[10px] text-slate-400">{getFiliereName(u.filiereId!)} &bull; {getDeptName(u.departementId!)}</p>
                                      </div>
                                    ) : (
                                      <span className="text-slate-400 font-medium select-none text-[11px]">Enseignement Universitaire</span>
                                    )}
                                  </td>
                                </tr>
                              ))}
                            </tbody>
                          </table>
                        </div>
                      </div>
                    )}

                  </div>
                )}

              </div>
            )}

          </div>

        ) : (
          
          /* =========================================================
             SECTION II : EXPLORATEUR DE CODE PHP (XAMPP EXPORT TYPE)
             ========================================================= */
          <motion.div 
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            className="flex-1 bg-white border border-slate-200 shadow-lg rounded-2xl overflow-hidden flex flex-col md:flex-row min-h-[550px]"
          >
            
            {/* Volet Latéral : Liste des fichiers de l'architecture MVC */}
            <div className="w-full md:w-80 bg-slate-950 text-slate-300 border-r border-slate-800 shrink-0 flex flex-col justify-between">
              
              <div className="p-5 flex flex-col gap-4">
                <div className="flex items-center gap-2 border-b border-slate-800 pb-3">
                  <FileCode className="w-6 h-6 text-amber-500" />
                  <div>
                    <h3 className="text-sm font-bold text-white tracking-wide uppercase font-display">Workspace PHP</h3>
                    <p className="text-[10px] text-slate-400">Architecture MVC pour XAMPP</p>
                  </div>
                </div>

                <div className="flex flex-col gap-1.5 select-none">
                  
                  {/* Fichier SQL principal */}
                  <button 
                    onClick={() => setSelectedPHPFile('upl_ressources.sql')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono font-medium flex items-center gap-2 transition ${selectedPHPFile === 'upl_ressources.sql' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <Layers className="w-4 h-4 text-amber-500" /> upl_ressources.sql
                  </button>

                  <div className="my-2 border-t border-slate-900"></div>

                  {/* Arborescence des sous-dossiers */}
                  <div className="text-[10px] uppercase font-bold tracking-wider text-slate-500 mb-1 px-1">MVC Classes</div>

                  <button 
                    onClick={() => setSelectedPHPFile('config/database.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'config/database.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <Settings className="w-4 h-4 text-sky-400" /> config/database.php
                  </button>

                  <button 
                    onClick={() => setSelectedPHPFile('index.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'index.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <FileCode className="w-4 h-4 text-emerald-400" /> index.php
                  </button>

                  <button 
                    onClick={() => setSelectedPHPFile('models/Utilisateur.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'models/Utilisateur.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <Users className="w-4 h-4 text-violet-400" /> models/Utilisateur.php
                  </button>

                  <button 
                    onClick={() => setSelectedPHPFile('models/Fichier.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'models/Fichier.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <BookOpen className="w-4 h-4 text-rose-400" /> models/Fichier.php
                  </button>

                  <button 
                    onClick={() => setSelectedPHPFile('controllers/EtudiantController.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'controllers/EtudiantController.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <Compass className="w-4 h-4 text-amber-400" /> controllers/EtudiantController.php
                  </button>

                  <button 
                    onClick={() => setSelectedPHPFile('views/pdf_viewer.php')}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono flex items-center gap-2 transition ${selectedPHPFile === 'views/pdf_viewer.php' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'hover:bg-slate-900 border border-transparent'}`}
                  >
                    <Eye className="w-4 h-4 text-red-400" /> views/pdf_viewer.php
                  </button>

                </div>
              </div>

              {/* Information Base */}
              <div className="p-4 bg-slate-900 border-t border-slate-800/80">
                <div className="flex gap-2 items-start text-[11px] text-slate-400">
                  <Info className="w-4 h-4 text-amber-500 shrink-0 mt-0.5" />
                  <div>
                    <p className="font-semibold text-slate-200">Prêt pour XAMPP</p>
                    <p className="mt-0.5 leading-relaxed text-[10px]">Toutes ces classes PHP sont physiquement créées à la racine pour votre extraction directe !</p>
                  </div>
                </div>
              </div>

            </div>

            {/* Centre d'affichage du Code Source */}
            <div className="flex-1 bg-slate-900 p-6 flex flex-col justify-between overflow-hidden">
              <div>
                
                {/* Entête code */}
                <div className="flex justify-between items-center border-b border-slate-800 pb-3 mb-4">
                  <div className="flex items-center gap-2 text-slate-400">
                    <FileCode className="w-4 h-4 text-amber-500" />
                    <span className="font-mono text-xs">{selectedPHPFile}</span>
                  </div>

                  <div className="flex gap-2">
                    <button 
                      onClick={() => handleCopyCode(activePHPFileContent)}
                      className="px-3 py-1.5 rounded-lg bg-slate-850 hover:bg-slate-800 text-slate-300 hover:text-white text-xs font-semibold font-mono border border-slate-700 hover:border-slate-600 transition flex items-center gap-1.5"
                    >
                      {copiedFile === selectedPHPFile ? <Check className="w-3.5 h-3.5 text-emerald-400" /> : <Copy className="w-3.5 h-3.5" />}
                      {copiedFile === selectedPHPFile ? 'Copié !' : 'Copier'}
                    </button>
                    <button 
                      onClick={() => alert('Ce fichier OO-MVC au format PHP 8 et son script SQL associé d\'importation complète sont disponibles directement dans l\'arborescence de fichiers de votre workspace AI Studio pour téléchargement global. Pour exporter l\'entièreté du projet en ZIP, utilisez l\'icône exporter dans le menu Paramètres de l\'éditeur.')}
                      className="px-3 py-1.5 rounded-lg bg-blue-900/50 hover:bg-blue-900 text-amber-400 text-xs font-semibold hover:text-white transition flex items-center gap-1"
                    >
                      <Download className="w-3.5 h-3.5" /> Télécharger source .php
                    </button>
                  </div>
                </div>

                {/* Bloc de code syntax-highlighted ou brut */}
                <div className="overflow-auto max-h-[460px] bg-slate-950/70 p-4 rounded-xl border border-slate-800/50">
                  <pre className="text-emerald-400 font-mono text-xs leading-relaxed select-all">
                    <code>{activePHPFileContent}</code>
                  </pre>
                </div>

              </div>

              <div className="mt-4 pt-4 border-t border-slate-800/80 text-[11px] text-slate-500 font-mono text-center flex justify-between">
                <span>Language: PHP 8+ Object-Oriented</span>
                <span>UPL RESOURCES &bull; SQL BINDINGS ENABLED APIS</span>
              </div>

            </div>

          </motion.div>
        )}

      </main>

      {/* =========================================================
         MODAL / VISUALISEUR IMMERSIF PDF (PDF.JS SIMULATION)
         ========================================================= */}
      <AnimatePresence>
        {viewerFile && (
          <motion.div 
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className="fixed inset-0 bg-slate-900/95 backdrop-blur-sm z-50 flex flex-col"
          >
            {/* Toolbar PDF */}
            <div className="bg-blue-950 border-b-2 border-amber-500 py-3 px-6 text-white flex justify-between items-center shadow-lg">
              <div className="flex items-center gap-3">
                <button 
                  onClick={() => setViewerFile(null)}
                  className="bg-slate-800 hover:bg-slate-700 text-white rounded-full p-2 border border-slate-700"
                >
                  <ArrowLeft className="w-4 h-4" />
                </button>
                <div>
                  <h4 className="text-sm font-bold text-white mb-0.5 leading-tight">{viewerFile.titre}</h4>
                  <p className="text-[10px] text-amber-400 font-sans tracking-wide">Visualiseur en ligne sécurisé PDF.js UPL</p>
                </div>
              </div>

              <div className="flex items-center gap-3 text-xs">
                <span className="px-2.5 py-1 rounded bg-slate-800 text-slate-350 font-mono border border-slate-705">
                  Fichier physique: {viewerFile.fichierPdf}
                </span>
                <span className="px-2.5 py-1 rounded bg-amber-500 text-blue-950 font-bold uppercase shrink-0">
                  Lecture autorisée
                </span>
              </div>
            </div>

            {/* Simulated scrollable document rendering of PDF.js */}
            <div className="flex-1 overflow-y-auto p-4 md:py-8 flex flex-col items-center gap-6 bg-slate-800 select-none">
              
              <div className="text-center text-slate-400 text-xs flex items-center gap-1.5"><Info className="w-3.5 h-3.5" /> Utilisez le défilement (scroll) vertical pour lire l'intégralité des pages du cours.</div>

              {/* Page 1 */}
              <div className="max-w-2xl w-full bg-white shadow-2xl rounded-lg p-8 md:p-12 border border-slate-300 aspect-[1/1.4] flex flex-col justify-between shrink-0 hover:shadow-emerald-500/10 transition-shadow">
                <div className="flex justify-between items-start">
                  <GraduationCap className="w-10 h-10 text-blue-900" />
                  <span className="text-[11px] font-mono uppercase text-slate-400">Page 1 / 3 (Page de garde)</span>
                </div>
                <div className="my-12 text-center">
                  <p className="text-xs tracking-widest text-[#c5a059] font-bold uppercase font-display">UNIVERSITÉ PROTESTANTE DE LUBUMBASHI (UPL)</p>
                  <h1 className="text-2xl md:text-3xl font-bold font-display text-blue-950 mt-4 leading-tight border-b-2 border-slate-200 pb-6 mb-4">{viewerFile.titre}</h1>
                  <p className="text-sm font-medium text-slate-600 font-sans max-w-sm mx-auto">{viewerFile.description}</p>
                </div>
                <div className="flex justify-between items-center text-[10px] text-slate-400 font-mono border-t pt-4">
                  <span>Enseignant: PR. {getProfName(viewerFile.professeurId)}</span>
                  <span>Copyright UPL Academic Core</span>
                </div>
              </div>

              {/* Page 2 */}
              <div className="max-w-2xl w-full bg-white shadow-2xl rounded-lg p-8 md:p-12 border border-slate-300 aspect-[1/1.4] flex flex-col justify-between shrink-0">
                <div className="flex justify-between items-start">
                  <span className="text-xs text-blue-900 font-bold">UPL RESOURCES &bull; CORPS COURS</span>
                  <span className="text-[11px] font-mono uppercase text-slate-400">Page 2 / 3</span>
                </div>
                <div className="my-6">
                  <h4 className="text-sm font-bold text-slate-800 border-b pb-1.5 mb-3 uppercase">Chapitre I. Fondements théoriques et méthodologies</h4>
                  <p className="text-xs leading-relaxed text-slate-600 mb-4">
                    Les cours partagés sur cette plateforme de ressources universitaires s'inscrivent de manière directe dans le syllabus validé par le conseil de direction académique pour l'année universitaire en cours. Les concepts théoriques expliqués par vos enseignants durant les séances magistrales en présentiel font écho aux documents de travail consignés dans cette ressource.
                  </p>
                  <div className="p-4 bg-slate-50 border rounded-xl my-4">
                    <p className="text-[11px] font-bold font-mono uppercase tracking-wide text-slate-500">Formule clef ou règle d'analyse :</p>
                    <p className="text-xs font-mono text-blue-900 mt-1.5 leading-relaxed bg-white p-2.5 rounded border">
                      F(x_dept, y_filiere, z_prom) = &int; (Cours_Autorise_PDF) / s_droits
                    </p>
                  </div>
                  <p className="text-xs leading-relaxed text-slate-600 mt-4">
                    Toute reproduction, diffusion non-autorisée en dehors du périmètre de l'Université Protestante de Lubumbashi ou exploitation commerciale fait l'objet de sanctions disciplinaires.
                  </p>
                </div>
                <div className="flex justify-between items-center text-[10px] text-slate-400 font-mono border-t pt-4">
                  <span>Option: {getFiliereName(viewerFile.filiereId)}</span>
                  <span>UPL Portail 2026</span>
                </div>
              </div>

              {/* Page 3 */}
              <div className="max-w-2xl w-full bg-white shadow-2xl rounded-lg p-8 md:p-12 border border-slate-300 aspect-[1/1.4] flex flex-col justify-between shrink-0">
                <div className="flex justify-between items-start">
                  <span className="text-xs text-blue-950 font-bold">UPL RESOURCES &bull; EXERCICES</span>
                  <span className="text-[11px] font-mono uppercase text-slate-400">Page 3 / 3</span>
                </div>
                <div className="my-6">
                  <h4 className="text-sm font-bold text-slate-800 border-b pb-1.5 mb-3 uppercase">Chapitre II. Exercices résolus & travaux pratiques</h4>
                  <p className="text-xs leading-relaxed text-slate-600 mb-3">
                    À la fin de ce chapitre, l'étudiant doit effectuer des analyses approfondies sur les cas pratiques soumis par le titulaire. Les rendus académiques individuels devront respecter scrupuleusement les consignes de rédaction d'UPL :
                  </p>
                  <ul className="text-xs text-slate-600 list-disc list-inside flex flex-col gap-2 bg-amber-500/5 p-4 rounded-xl border border-amber-500/10">
                    <li><strong className="text-slate-800">Cadrage</strong> : Marges de 2.5cm, style Arial ou Times New Roman taille 11.</li>
                    <li><strong className="text-slate-800">Matricule</strong> : Le matricule étudiant doit figurer de manière indélébile en en-tête de chaque page déposée.</li>
                    <li><strong className="text-slate-800">Évaluation</strong> : Pour tout complément d'explication, posez de directes questions au professeur lors du cours magistral en présentiel.</li>
                  </ul>
                </div>
                <div className="flex justify-between items-center text-[10px] text-slate-400 font-mono border-t pt-4">
                  <span>Classe: {getPromotionName(viewerFile.promotionId)}</span>
                  <span>Fin du document</span>
                </div>
              </div>

            </div>
          </motion.div>
        )}
      </AnimatePresence>

      {/* --- FOOTER GENERAL DE L'APPPLET --- */}
      <footer className="bg-slate-900 border-t border-slate-800 py-6 mt-12 text-slate-400 text-xs">
        <div className="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
          <p className="mb-0 text-center sm:text-left">&copy; {new Date().getFullYear()} Université Protestante de Lubumbashi (UPL). Tous droits réservés.</p>
          <div className="flex gap-4 font-mono text-[10px] tracking-wide">
            <span>PHP 8.1 MVC (Orienté Objet)</span>
            <span>&bull;</span>
            <span>MySQL XAMPP Integration</span>
          </div>
        </div>
      </footer>

    </div>
  );
}
