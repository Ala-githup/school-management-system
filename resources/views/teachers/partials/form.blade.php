  <x-form.input
            label="Name"
            name="name"
            :value="$teacher->name ?? ''"
        />
    <x-form.input
            label="Email"
            name="email"
            type="email"
            :value="$teacher->email ?? ''"
        />

        <x-form.input
            label="Phone"
            name="phone"
            type="tel"
            :value="$teacher->phone ?? ''"
        />
        <x-form.input
            label="Specialization"
            name="specialization"
             :value="$teacher->specialization ?? ''"
        />
        <x-form.select
    label="Classroom"
    name="classroom_id"
    :options="$classrooms"
    :value="$teacher->classroom_id ?? ''"
/>
