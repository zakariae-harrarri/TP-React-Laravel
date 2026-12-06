import {useEffect,useState} from 'react';
const vide=champs=>Object.fromEntries(champs.map(c=>[c,'']));
export default function CrudResource({endpoint,champs}){
 const url='/api/'+endpoint;
 const [lignes,setLignes]=useState([]),[form,setForm]=useState(vide(champs)),[editingId,setEditingId]=useState(null),[message,setMessage]=useState('');
 const charger=async()=>{const r=await fetch(url);if(!r.ok)throw Error('HTTP '+r.status);setLignes(await r.json());};
 useEffect(()=>{charger().catch(e=>setMessage(e.message));},[]);

 async function envoyer(u,options){
  const r=await fetch(u,{...options,headers:{'Content-Type':'application/json',Accept:'application/json'}});
  if(!r.ok){const d=await r.json().catch(()=>({}));throw Error(d.message||'HTTP '+r.status);}
 }
 function preparer(row){setEditingId(row.id);setForm(Object.fromEntries(champs.map(c=>[c,row[c]??''])));}
 function annuler(){setEditingId(null);setForm(vide(champs));}

 async function enregistrer(e){e.preventDefault();try{
  await envoyer(editingId?`${url}/${editingId}`:url,{method:editingId?'PUT':'POST',body:JSON.stringify(form)});
  annuler();await charger();setMessage('Enregistrement réussi');
 }catch(e){setMessage(e.message);}}

 async function supprimer(id){
  if(!window.confirm('Confirmer la suppression ?'))return;
  try{await envoyer(`${url}/${id}`,{method:'DELETE'});await charger();setMessage('Suppression réussie');}
  catch(e){setMessage(e.message);}
 }

 return <>
  <form onSubmit={enregistrer}>
   {champs.map(c=><input key={c} type={c==='date'?'date':'text'} placeholder={c} value={form[c]}
     onChange={e=>setForm({...form,[c]:e.target.value})} required/>)}
   <button>{editingId?'Modifier':'Ajouter'}</button>
   {editingId&&<button type='button' onClick={annuler}>Annuler</button>}
  </form>
  <p>{message}</p>
  <table><thead><tr><th>ID</th>{champs.map(c=><th key={c}>{c}</th>)}<th>Actions</th></tr></thead>
  <tbody>{lignes.map(l=><tr key={l.id}><td>{l.id}</td>{champs.map(c=><td key={c}>{l[c]}</td>)}
   <td><button type='button' onClick={()=>preparer(l)}>Modifier</button>
   <button type='button' onClick={()=>supprimer(l.id)}>Supprimer</button></td></tr>)}</tbody></table>
 </>;
}