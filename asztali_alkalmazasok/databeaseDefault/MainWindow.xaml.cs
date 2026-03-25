using MySql.Data.MySqlClient;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace databeaseDefault
{
    /// <summary>
    /// Interaction logic for MainWindow.xaml
    /// </summary>
    public partial class MainWindow : Window
    {
        private AdatbazisKezelo db = new AdatbazisKezelo(); // meghivod az adatbazis kezelo classodat

        public MainWindow()

        {
            InitializeComponent();
            TipusComboBox.ItemsSource = db.GetTypes(); // igy tudod hozzárendelni egy comboboxhoz, itemssourcejához.
            TipusComboBox.SelectedIndex = 0; // megcsináljuk hogy az elsö legyen kiválasztva
        }

        private void KeresesGomb_Click(object sender, RoutedEventArgs e) // ez a gomb clickhez hozzá kötött függvény.
        {
            try
            {
                if (!float.TryParse(MaxArInput.Text,out float ar)) // megnézzük hogy floattá lehet e változtatni a textet, az "out float ar" használható utána változoként ha sikeres
                {
                    throw new Exception("Hibás adatok.");
                }
                DataGrid1.ItemsSource = db.GetPerfumeByType(TipusComboBox.SelectedItem.ToString(),ar); // lekérés
            }
            catch (Exception err)
            {
                MessageBox.Show("Hiba: "+err.Message);
            }
        }
    }
}
