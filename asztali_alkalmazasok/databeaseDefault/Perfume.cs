using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace databeaseDefault
{
    internal class Perfume
    {
        public Perfume(string brandName, string name, float price)
        {
            BrandName = brandName;
            Name = name;
            Price = price;
        }

        public string BrandName { get; set; }
        public string Name { get; set; }
        public float Price { get; set; }
    }
}
