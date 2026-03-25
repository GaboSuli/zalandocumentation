using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Data;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace databeaseDefault
{
    internal class AdatbazisKezelo
    {
        private string connectionStr = "server=localhost;uid=root;pwd=;database=parfumcenter"; // ez a connection string, ez kell majd hogy tudj csatlakozni az adatbázishoz
        //server mindig localhost, uid mindig root, password mindig üres, a database pedig a használni való adatbázis neve.
        public List<string> GetTypes() // ez egy function ami vissza ad egy string listát.
        {
            List<string> temp = new List<string>();
            using (MySqlConnection connection = new MySqlConnection(connectionStr)) // igy hozol létre connectiont
            {
                connection.Open(); // muszály megnyitni az opennel különben nem müködik a lekérés
                string sql = "Select distinct type from perfumes"; // ez a sql parancs
                using (MySqlCommand cmd = new MySqlCommand(sql,connection)) // igy hozol létre sql parancsot
                {
                    using (MySqlDataReader reader = cmd.ExecuteReader()) // igy hozol létre egy olvasót.
                    {
                        while (reader.Read()) // át mész az adatok sorjain
                        {
                            temp.Add(reader.GetString("type")); // reader.GetString-gel tudsz lekérni az adatbol string tipusu adatot, szinte minden adat tipusra van Get függvény.
                        }
                    }
                }
            }
            return temp; // vissza adod a listát
        }
        public List<Perfume> GetPerfumeByType(string type, float price) // ez egy paraméteres lekérés
        {
            List<Perfume> temp = new List<Perfume>();
            using (MySqlConnection connection = new MySqlConnection(connectionStr))
            {
                connection.Open();
                string sql = "Select brands.brandname,perfumes.name,perfumes.price from perfumes inner join brands on brands.brandid = perfumes.brandid where type = @type and price < @price";
                using (MySqlCommand cmd = new MySqlCommand(sql, connection))
                {
                    cmd.Parameters.AddWithValue("@type",type); // igy tudsz hozzáadni paramétereket a sql parancsodhoz
                    cmd.Parameters.AddWithValue("@price", price); 
                    using (MySqlDataReader reader = cmd.ExecuteReader())
                    {
                        while (reader.Read())
                        {
                            temp.Add(new Perfume(reader.GetString("BrandName"), reader.GetString("Name"), reader.GetFloat("Price")));
                        }
                    }
                }
            }
            return temp;
        }
    }
}
