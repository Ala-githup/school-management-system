  <x-form.input
            label="Name"
            name="name"
            :value="$student->name ?? ''"
        />
    <x-form.input
            label="Email"
            name="email"
            type="email"
            :value="$student->email ?? ''"
        />

        <x-form.input
            label="Phone"
            name="phone"
            type="tel"
            :value="$student->phone ?? ''"
        />
        <x-form.input
            label="Birth Date"
            name="birth_date"
            type="date"
             :value="$student->birth_date ?? ''"
        />
        <x-form.select
    label="Classroom"
    name="classroom_id"
    :options="$classrooms"
    :value="$student->classroom_id ?? ''"
/>
