# 🌙 RegistryWDesign
<div align="center">

![RegistryWDesign](https://img.shields.io/badge/RegistryWDesign-Gothic%20Theme-8B5CF6?style=for-the-badge&logo=php&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

**Un sistema CRUD educativo y minimalista para registro de usuarios**  
*Construido con HTML, CSS y PHP puro para aprendizaje*

[🚀 Quick Start](#-quick-start) • [📖 Documentation](#-documentation) • [🔧 Troubleshooting](#-troubleshooting) • [🎨 Customization](#-customization)

</div>

---

## 🎯 **Características**

- 🌙 **Diseño gótico/nocturno** con tema oscuro y efectos visuales
- ✅ **Validación completa** con HTML5 y PHP
- 🗄️ **Base de datos MariaDB/MySQL** para sistema de usuarios
- 📚 **Código educativo** y bien comentado
- 🚫 **Sin frameworks** - PHP puro para aprendizaje
- 🔒 **Sistema de sesiones** completo
- 📱 **Responsive design** para móviles

---

## 🚀 **Quick Start**

### **1. Start Your Database**
```bash
# Make sure MariaDB/MySQL is running
sudo systemctl start mariadb
# OR if using XAMPP, start XAMPP Control Panel
```

### **2. Verify Database Setup**
Visit: `http://localhost:8000/php/check_table.php`
- This validates that your `usuarios` table has the correct structure

### **3. Start PHP Server**
```bash
cd /home/archy_mechy/Documents/RegistryWDesign
php -S localhost:8000
```

### **4. Test the System**
Visit: `http://localhost:8000/php/check_table.php` - Validate table structure
Visit: `http://localhost:8000/php/test_complete.php` - Complete system test
Visit: `http://localhost:8000/register.html` - Registration form

---

## 📖 **Documentation**

### **🎯 Registration Flow**

1. **User fills form** → `register.html`
2. **Form submits** → `php/registrar.php`
3. **Script includes** → `php/conexion.php`
4. **Data validation** → Check all fields
5. **Database check** → Verify no duplicates
6. **Insert user** → Save to database
7. **Show result** → Success or error message

### **🔧 Debug Mode**

#### **Test Database Connection**
Visit: `http://localhost:8000/php/conexion.php?debug=1`
- Should show: `<!-- ✅ Conexión exitosa a la base de datos -->`

#### **Test Registration Process**
Visit: `http://localhost:8000/php/registrar.php?debug=1`
- Shows POST data when form is submitted

### **📁 File Structure**
```
RegistryWDesign/
├── register.html          # Registration form
├── login.html            # Login form
├── dashboard.php         # User dashboard
├── php/
│   ├── conexion.php      # Database connection
│   ├── registrar.php     # Registration logic
│   ├── login.php         # Login logic
│   ├── logout.php        # Logout logic
│   └── check_table.php    # Table structure validation
├── css/
│   └── style.css         # Gothic styling
└── images/               # Background images
```

### **🗄️ Database Schema**
```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    clave VARCHAR(50) NOT NULL,  -- Plain text for educational purposes
    telefono VARCHAR(8) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### **🎨 Design Features**

- **Nocturnal theme** with dark gradients
- **Blur effects** and transparencies
- **Smooth animations** on hover
- **Real-time validation** feedback
- **Responsive design** for mobile devices

### **🔧 Functionalities**

#### **User Registration**
- Name validation (uppercase only)
- Unique email verification
- Plain text passwords (educational purposes)
- 8-digit phone numbers

#### **Login System**
- Secure authentication
- Persistent sessions
- Personalized dashboard
- Secure logout

#### **Validations**
- **HTML5**: `required`, `pattern`, `minlength`
- **PHP**: Email, phone, names, duplicates
- **Feedback**: Spanish messages

---

## 🔧 **Troubleshooting**

### **🚨 "Unknown database 'bd_pruepa'"**
**Solution:**
1. Make sure your database server is running
2. Create the database: `CREATE DATABASE bd_pruepa;`
3. Create the table structure (see check_table.php for SQL)

### **🚨 "Call to undefined function mysqli_connect()"**
**Solution:**
```bash
sudo pacman -S php-mysqli
# Restart PHP server
php -S localhost:8000
```

### **🚨 "No se recibieron datos del formulario"**
**Solution:**
- ✅ Use: `http://localhost:8000/register.html`
- ❌ Don't: Open file directly in browser

### **🚨 "Método no permitido"**
**Solution:**
- Use the form properly: `http://localhost:8000/register.html`
- Don't access PHP files directly

### **🚨 "Faltan campos requeridos"**
**Solution:**
Fill ALL fields with correct format:
- **Name**: JUAN (uppercase only)
- **Surname**: PEREZ GARCIA (uppercase only)
- **Email**: juan@ejemplo.com
- **Username**: juan123
- **Password**: 123456 (min 6 chars)
- **Phone**: 12345678 (exactly 8 digits)

### **🚨 "El usuario ya está registrado"**
**Solution:**
- Use different username/email
- Or check existing users in database

### **✅ Success Indicators**
- ✅ Database connection works
- ✅ Registration form loads
- ✅ User can register successfully
- ✅ User can login after registration
- ✅ Data appears in database

---

## 🎨 **Customization**

### **Change Colors**
Edit `css/style.css`:
```css
:root {
  --primary-color: #00d0d0;    /* Primary color */
  --background: #121212;       /* Background */
  --text: #f0f0f0;            /* Text color */
}
```

### **Modify Validations**
Edit `php/registrar.php`:
```php
// Change phone pattern
if (!preg_match('/^[0-9]{8}$/', $telefono)) {
    $errores[] = "El teléfono debe tener exactamente 8 dígitos";
}
```

### **Database Configuration**
Edit `php/conexion.php`:
```php
$conexion = mysqli_connect("localhost", "root", "", "bd_pruepa");
```

---

## 🚀 **Deployment**

### **Apache/Nginx**
1. Upload files to web directory
2. Configure database on server
3. Run `setup_database.php`
4. Verify file permissions

### **Security Considerations**
- Change database credentials
- Use HTTPS in production
- Configure firewall
- Update PHP regularly

---

## 🎓 **Educational Purpose**

This project is designed for:
- **Learning pure PHP** without frameworks
- **Understanding basic CRUD** operations
- **Practicing frontend/backend validation**
- **Managing user sessions**
- **Designing responsive interfaces**

---

## 📝 **License**

Educational project - Free use for learning.

---

<div align="center">

**Desarrollado con ❤️ para el aprendizaje de desarrollo web**

[⬆️ Back to Top](#-registrywdesign)

</div>