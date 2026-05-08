package com.example.baiktr

import android.os.Bundle
import android.widget.Button
import android.widget.EditText
import android.widget.ListView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat

class MainActivity : AppCompatActivity() {

    private lateinit var etName: EditText
    private lateinit var btnAdd: Button
    private lateinit var btnUpdate: Button
    private lateinit var btnDelete: Button
    private lateinit var listView: ListView

    private val countryList = ArrayList<Country>()
    private lateinit var adapter: CountryAdapter
    private var selectedIndex: Int = -1

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main)) { v, insets ->
            val systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars())
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom)
            insets
        }

        etName = findViewById(R.id.etName)
        btnAdd = findViewById(R.id.btnAdd)
        btnUpdate = findViewById(R.id.btnUpdate)
        btnDelete = findViewById(R.id.btnDelete)
        listView = findViewById(R.id.listView)

        // Initialize with some data
        countryList.add(Country("Vietnam", R.mipmap.ic_launcher))
        countryList.add(Country("Japan", R.mipmap.ic_launcher))
        
        adapter = CountryAdapter(this, countryList)
        listView.adapter = adapter

        // Add
        btnAdd.setOnClickListener {
            val name = etName.text.toString().trim()
            if (name.isNotEmpty()) {
                countryList.add(Country(name, R.mipmap.ic_launcher))
                adapter.notifyDataSetChanged()
                etName.text.clear()
            } else {
                Toast.makeText(this, "Vui lòng nhập tên", Toast.LENGTH_SHORT).show()
            }
        }

        // Selection for Edit/Delete
        listView.setOnItemClickListener { _, _, position, _ ->
            selectedIndex = position
            etName.setText(countryList[position].name)
        }

        // Update
        btnUpdate.setOnClickListener {
            if (selectedIndex != -1) {
                val newName = etName.text.toString().trim()
                if (newName.isNotEmpty()) {
                    countryList[selectedIndex].name = newName
                    adapter.notifyDataSetChanged()
                    etName.text.clear()
                    selectedIndex = -1
                } else {
                    Toast.makeText(this, "Vui lòng nhập tên", Toast.LENGTH_SHORT).show()
                }
            } else {
                Toast.makeText(this, "Vui lòng chọn 1 mục để sửa", Toast.LENGTH_SHORT).show()
            }
        }

        // Delete
        btnDelete.setOnClickListener {
            if (selectedIndex != -1) {
                countryList.removeAt(selectedIndex)
                adapter.notifyDataSetChanged()
                etName.text.clear()
                selectedIndex = -1
            } else {
                Toast.makeText(this, "Vui lòng chọn 1 mục để xóa", Toast.LENGTH_SHORT).show()
            }
        }
    }
}