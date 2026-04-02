<template>
  <div class="form-container">
    <h2>Tambah Kategori</h2>

    <div class="form-group">
      <label>Nama Kategori</label>
      <input v-model="form.kategori" type="text" placeholder="Masukkan nama kategori" required />
    </div>

    <div class="form-group">
      <label>Foto Kategori</label>
      <div class="upload-area" @click="triggerFileInput">
        <div v-if="previewImage" class="preview">
          <img :src="previewImage" alt="Preview" />
        </div>
        <div v-else class="placeholder">
          <p>Klik atau seret file di sini</p>
        </div>
        <input
          ref="fileInput"
          type="file"
          accept="image/*"
          @change="handleFileChange"
          hidden
        />
      </div>
      <div class="file-info" v-if="selectedFile">
        {{ selectedFile.name }}
      </div>
    </div>

    <div class="form-actions">
      <router-link to="/kasir" class="btn-back">← Back</router-link>
      <button type="submit" @click.prevent="submitForm" :disabled="loading" class="btn-save">
        {{ loading ? 'Menyimpan...' : 'Simpan' }}
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'KategoriTambah',
  data() {
    return {
      form: {
        kategori: '',
        gambar: null // akan berisi File object
      },
      previewImage: null,
      selectedFile: null,
      loading: false
    }
  },
  methods: {
    triggerFileInput() {
      this.$refs.fileInput.click();
    },

    handleFileChange(e) {
      const file = e.target.files[0];
      if (!file) return;

      this.selectedFile = file;
      this.form.gambar = file;

      // Buat preview gambar
      const reader = new FileReader();
      reader.onload = (e) => {
        this.previewImage = e.target.result;
      };
      reader.readAsDataURL(file);
    },

    async submitForm() {
  if (!this.form.kategori.trim()) {
    alert('Nama kategori wajib diisi!');
    return;
  }

  this.loading = true;

  const formData = new FormData();
  formData.append('kategori', this.form.kategori);
  if (this.form.gambar) {
    formData.append('gambar', this.form.gambar);
  }

  try {
    const response = await fetch('http://localhost:8000/api/kategori', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if (result.success) {
      alert('Kategori berhasil ditambahkan!');
      this.$router.push('/kasir');
    } else {
      // ✅ Tampilkan error detail
      if (result.errors) {
  const errors = Object.values(result.errors).flat().join('\n');
  alert('Gagal:\n' + errors);
} else {
  alert('Gagal: ' + (result.message || 'Terjadi kesalahan'));
}
    }

  } catch (error) {
    console.error('Error:', error);
    alert('Terjadi kesalahan jaringan.\nCek console untuk detail.');
  } finally {
    this.loading = false;
  }
}
  }
}
</script>

<style scoped>
.form-container {
  padding: 32px;
  max-width: 500px;
  margin: 40px auto;
  background: white;
  border-radius: 14px;
  box-shadow: 0 6px 24px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C; /* Rosy Brown */
}

.form-container h2 {
  text-align: center;
  margin-bottom: 28px;
  color: #105666; /* Midnight Green */
  font-weight: 700;
  font-size: 24px;
  letter-spacing: -0.5px;
  padding-bottom: 12px;
  border-bottom: 2px solid #D3968C; /* Rosy Brown */
}

.form-group {
  margin-bottom: 24px;
}

.form-group label {
  display: block;
  margin-bottom: 10px;
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  font-size: 14px;
  letter-spacing: -0.2px;
}

.form-group input[type="text"] {
  width: 100%;
  padding: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

.form-group input[type="text"]:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.upload-area {
  width: 100%;
  height: 160px;
  border: 2px dashed #D3968C; /* Rosy Brown */
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  background: #F0E9D2; /* Lighter Beige */
  position: relative;
  overflow: hidden;
  transition: all 0.25s ease;
}

.upload-area:hover {
  border-color: #839958; /* Moss Green */
  background: #F7F4D5; /* Beige */
  transform: scale(1.01);
}

.placeholder {
  text-align: center;
  color: #0A3323; /* Dark Green */
  font-size: 14px;
  opacity: 0.7;
}

.preview img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
  border-radius: 8px;
}

.file-info {
  margin-top: 10px;
  font-size: 13px;
  color: #0A3323; /* Dark Green */
  word-break: break-all;
  background: #F7F4D5; /* Beige */
  padding: 6px 10px;
  border-radius: 6px;
  border-left: 3px solid #839958; /* Moss Green */
}

.form-actions {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  margin-top: 32px;
}

.btn-back {
  padding: 12px 24px;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  text-decoration: none;
  border-radius: 8px;
  display: inline-block;
  text-align: center;
  font-weight: 600;
  border: 1px solid #D3968C; /* Rosy Brown */
  transition: all 0.25s ease;
  flex: 1;
}

.btn-back:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}

.btn-save {
  padding: 12px 24px;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
  border-radius: 8px;
  cursor: pointer;
  display: inline-block;
  text-align: center;
  font-weight: 600;
  flex: 1;
  transition: all 0.25s ease;
}

.btn-save:disabled {
  background: #D3968C; /* Rosy Brown */
  color: #0A3323; /* Dark Green */
  border-color: #D3968C; /* Rosy Brown */
  cursor: not-allowed;
  opacity: 0.6;
}

.btn-save:hover:not(:disabled) {
  background: #758D4F; /* Slightly darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}
</style>