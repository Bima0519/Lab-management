import express from 'express';
import cors from 'cors';
import mysql from 'mysql2';
const app = express();
app.use(cors());
app.use(express.json());
const db = mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'lab_management'
});
db.connect(err => { if(err) console.error('DB err', err); else console.log('Connected to MySQL'); });
app.post('/api/booking', (req, res) => {
  const { lab_id, lab_name, name, class: kelas, date, start_time, end_time } = req.body;
  const sql = 'INSERT INTO bookings_node (lab_id, lab_name, name, class, date, start_time, end_time) VALUES (?,?,?,?,?,?,?)';
  db.query(sql, [lab_id, lab_name, name, kelas, date, start_time, end_time], (err, result) => {
    if(err) { console.error(err); return res.status(500).json({ message: 'Gagal menyimpan booking' }); }
    res.json({ message: 'Booking berhasil dikirim!' });
  });
});
const PORT = 3000;
app.listen(PORT, () => console.log(`Node server running on http://localhost:${PORT}`));
