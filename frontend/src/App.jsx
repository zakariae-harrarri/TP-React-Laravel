import {useState} from 'react';
import CrudResource from './components/CrudResource';
import './App.css';
const modules={
 fournisseurs:['nom','ville'],
 articles:['designation','prix','stock'],
 clients:['nom','ville','email'],
 commandes:['numero','client_id','date','total']
};
export default function App(){
 const [page,setPage]=useState('fournisseurs');
 return <main><h1>Gestion commerciale</h1>
  <nav>{Object.keys(modules).map(p=><button key={p} onClick={()=>setPage(p)}>{p}</button>)}</nav>
  <h2>{page}</h2>
  <CrudResource key={page} endpoint={page} champs={modules[page]}/>
 </main>;
}