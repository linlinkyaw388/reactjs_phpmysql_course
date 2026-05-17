
import React, { useEffect, useState } from 'react'
import axios from 'axios'
import './App.css'



export function App() {

    const [users,setUsers] = useState([]);
    const [from,setFrom] = useState(
      {
        id:'',
        firstname:'',
        lastname:'',
        gender:'',
        country:'',
      }
    );

    const API = "http://localhost/reactjs_phpmysql/backend/";
    console.log(API + "insert.php");
    useEffect(() => {
      fetchUsers();
    }, []);

    const fetchUsers = ()=>{
      axios.get(API + "get.php")
        .then((res) => setUsers(res.data))
        // console.log("Data from PHP:", res.data)// ဒီမှာ စစ်ကြည့်ပါ
        .catch(err => console.error("Error fetching users", err));  
    }

    const handleChange = (e) =>{
      setFrom({...from,[e.target.name]:e.target.value});
    }

    const handleSubmit = () =>{
      if(!from.firstname || !from.lastname || !from.gender || !from.country){
        alert("Please fill all fields");
        return;
      }
      if(from.id){
        axios.post(API + "update.php",from)
          .then(() =>{
            fetchUsers();
            resetForm();
          })
          .catch(err => console.error("Error updating user", err));  
      }else{
        axios.post("http://localhost/reactjs_phpmysql/backend/insert.php",from)
          .then(() =>{
            fetchUsers();
            resetForm();
          })
          .catch(err => console.error("Error adding user", err));  
      }
    }

    const handleEdit = (user) =>{
      setFrom(user);
    }

    const handleDelete = (id) =>{
      if(window.confirm("Are you sure you want to delete this user?")) {
        // return;
      axios.post(API + "delete.php",{id})
      .then(() => fetchUsers())
      .catch(err => console.error("Error deleting user", err));
    }}

    const resetForm = () =>{
      setFrom({
        id:'',
        firstname:'',
        lastname:'',
        gender:'',
        country:'',
      })
    }

    const isFormValid =  from.firstname && from.lastname && from.gender && from.country;  
    return (
    <div className='container'>
      <h2>Users Management System React + PHP</h2>
      <div className='form'>
        <input type="text" name="firstname" placeholder="Firstname" onChange={handleChange} value={from.firstname}/>
        <input type="text" name="lastname" placeholder="Lastname" onChange={handleChange} value={from.lastname}/>
        <input type="text" name="gender" placeholder="Gender" onChange={handleChange} value={from.gender}/>
        <input type="text" name="country" placeholder="Country" onChange={handleChange} value={from.country}/>

        <button className='btn save' onClick={handleSubmit} disabled={!isFormValid}>
          {from.id ? "Update" : "Save"}  
        </button>  

        <button className='btn delete' onClick={resetForm}>Clear</button>
      </div>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Gender</th>
            <th>Country</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {users.length > 0 ? (
            users.map((user) => (
              // console.log(user),
              <tr key={user.id}>
                <td>{user.id}</td>
                <td>{user.firstname}</td>
                <td>{user.lastname}</td>
                <td>{user.gender}</td>
                <td>{user.country}</td>
                <td>
                  <button className='btn edit' onClick={() => handleEdit(user)}>Edit</button>
                  <button className='btn delete' onClick={() => handleDelete(user.id)}>Delete</button>
                </td>
              </tr>
            ))
          ) : (
            <tr>
              <td colSpan="5">No users found</td>
            </tr>
          )}
        </tbody>
      </table>

    </div>
    )

};

export default App